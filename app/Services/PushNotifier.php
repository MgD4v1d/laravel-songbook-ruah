<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\Roster;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class PushNotifier
{
    public function __construct(private Messaging $messaging) {}

    public function rosterPublished(Roster $roster): void
    {
        $choir = config('services.roster.choir');
        $masses = $roster->entries()->where('choir', 'like', "%{$choir}%")->count();
        $month = $roster->month->locale('es')->translatedFormat('F');

        $this->toActiveMembers(
            "Ya está el rol de {$month}",
            "{$masses} ".($masses === 1 ? 'misa' : 'misas')." de {$choir}. Ábrelo en la pestaña Rol.",
            ['type' => 'roster', 'month' => $roster->month->toDateString()],
        );
    }

    private function toActiveMembers(string $title, string $body, array $data): void
    {
        $tokens = DeviceToken::whereRelation('member', 'active', true)->pluck('token')->all();

        $message = CloudMessage::new()
            ->withNotification(Notification::create($title, $body))
            ->withData($data);

        // FCM acepta hasta 500 teléfonos por envío
        foreach (array_chunk($tokens, 500) as $chunk) {
            $report = $this->messaging->sendMulticast($message, $chunk);

            // Teléfonos que desinstalaron la app o cuyo token ya no sirve
            DeviceToken::whereIn('token', [...$report->unknownTokens(), ...$report->invalidTokens()])->delete();
        }
    }
}
