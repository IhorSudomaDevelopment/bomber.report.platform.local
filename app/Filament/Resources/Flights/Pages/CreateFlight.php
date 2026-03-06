<?php

namespace App\Filament\Resources\Flights\Pages;

use App\Filament\Resources\Flights\FlightResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateFlight extends CreateRecord
{
    /*** @var string */
    protected static string $resource = FlightResource::class;

    /*** @var bool */
    protected static bool $canCreateAnother = FALSE;

    /*** @return array|string[] */
    public function getBreadcrumbs(): array
    {
        return [];
    }

    /*** @return string */
    public function getTitle(): string
    {
        return 'Новий політ';
    }

    /**
     * @param array $data
     * @return Model
     */
    protected function handleRecordCreation(array $data): Model
    {
        $status = $data['status'];
        if ($data['personnel_200'] > 0 || $data['personnel_300'] > 0) {
            if ($data['personnel_200'] > 0) {
                $status = $status . ', ' . $data['personnel_200'] . ' - 200';
            }
            if ($data['personnel_300'] > 0) {
                $status = $status . ', ' . $data['personnel_300'] . ' - 300';
            }
        }
        $data['status'] = $status;
        $data           = array_merge($data, [
            'user_id'    => auth()->id(),
            'ammunition' => $this->formatAmmunition($data['ammunition_items'] ?? []),
        ]);
        return static::getModel()::create($data);
    }

    /*** @return Action */
    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Створити');
    }

    /*** @return Action */
    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Відхилити');
    }

    /*** @return string */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /*** @return string */
    protected function getCreatedRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * @param array $items
     * @return array
     */
    protected function formatAmmunition(array $items): array
    {
        return array_map(function($item) {
            return [
                'title'    => $item['ammunition'] ?? '-',
                'quantity' => $item['quantity'] ?? 0,
            ];
        }, $items);
    }
}
