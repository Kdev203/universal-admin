<?php

namespace Kdev203\UniversalAdmin\Support;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Str;
use Kdev203\UniversalAdmin\Models\EmailLog;
use Symfony\Component\Mime\Email;

class EmailLogger
{
    /** Jin mails ka "sent" confirm abhi nahi aaya: [['id' => 1, 'sig' => '...'], ...] */
    private static array $pending = [];

    public static function sending(MessageSending $event): void
    {
        $log = self::create($event, 'pending');

        if ($log && $event->message instanceof Email) {
            self::$pending[] = ['id' => $log->id, 'sig' => self::signature($event->message)];
        }
    }

    public static function blocked(MessageSending $event): void
    {
        self::create($event, 'blocked', 'Email sending is turned off in Settings.');
    }

    public static function sent(MessageSent $event): void
    {
        try {
            $message = $event->message;

            if (! $message instanceof Email) {
                return;
            }

            $signature = self::signature($message);

            foreach (array_reverse(array_keys(self::$pending)) as $index) {
                if (self::$pending[$index]['sig'] === $signature) {
                    EmailLog::whereKey(self::$pending[$index]['id'])->update(['status' => 'sent']);
                    unset(self::$pending[$index]);

                    return;
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Jo mails "sent" nahi ho payin (exception / process khatam), unhe failed mark karo */
       /** Jo mails "sent" nahi ho payin (exception / process khatam), unhe failed mark karo */
    public static function failPending(?\Throwable $exception = null): void
    {
        if (self::$pending === []) {
            return;
        }

        $ids = array_column(self::$pending, 'id');
        self::$pending = [];

        try {
            EmailLog::whereIn('id', $ids)->where('status', 'pending')->update([
                'status' => 'failed',
                'error' => $exception
                    ? Str::limit($exception->getMessage(), 1000, '')
                    : 'Sending failed or was interrupted. Check the mail configuration and the application log.',
            ]);

            Notifier::toAdmins(
                'Email delivery failed',
                count($ids) . ' email(s) could not be sent. Check the Email Logs for details.',
                route('universal-admin.email-logs.index', [], false),
                'danger',
                false
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private static function create(MessageSending $event, string $status, ?string $error = null): ?EmailLog
    {
        try {
            $message = $event->message;

            if (! $message instanceof Email) {
                return null;
            }

            return EmailLog::create([
                'status' => $status,
                'to_address' => self::addresses($message->getTo()),
                'from_address' => self::addresses($message->getFrom()),
                'subject' => Str::limit((string) $message->getSubject(), 500, ''),
                'template' => $event->data['templateSlug'] ?? null,
                'body' => self::body($message),
                'error' => $error,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    private static function addresses(array $addresses): string
    {
        return Str::limit(
            implode(', ', array_map(fn ($address) => $address->getAddress(), $addresses)),
            1000,
            ''
        );
    }

    private static function body(Email $message): ?string
    {
        $html = $message->getHtmlBody();

        if (! is_string($html)) {
            $text = $message->getTextBody();

            $html = is_string($text)
                ? '<pre style="white-space:pre-wrap;font-family:inherit">' . e($text) . '</pre>'
                : null;
        }

        return $html === null ? null : Str::limit($html, 100000, '');
    }

    private static function signature(Email $message): string
    {
        return md5(self::addresses($message->getTo()) . '|' . $message->getSubject());
    }
}