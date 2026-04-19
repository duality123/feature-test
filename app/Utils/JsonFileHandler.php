<?php
namespace App\Utils;

use App\Models\Supplier;
use App\Models\CltLayup;

class JsonFileHandler
{
    public function parseFile($file): array
    {
        return json_decode(file_get_contents($file->getRealPath()), true);
    }

    public function resolveLayup(Supplier $supplier, array $layupData): CltLayup
    {
        return $supplier->layups
            ->firstWhere('name', $layupData['name'])
            ?? $supplier->layups()->create([
                'name' => $layupData['name'],
            ]);
    }

    public function handleLayer($layup, array $layerData): ?array
    {
        $existing = $layup->layers
            ->firstWhere('layer_order', $layerData['layer_order']);

        if (!$existing) {
            $layup->layers()->create($this->mapLayerData($layerData));
            return null;
        }

        if ($this->isLayerConflict($existing, $layerData)) {
            return $this->formatConflict($layup, $existing, $layerData);
        }

        return null;
    }

    private function isLayerConflict($existing, array $incoming): bool
    {
        return $existing->thickness != ($incoming['thickness'] ?? 0) ||
               $existing->width != ($incoming['width'] ?? 0) ||
               $existing->layer_order != ($incoming['layer_order'] ??0) ||
               $existing->angle != ($incoming['angle'] ?? 0);
    }

    private function mapLayerData(array $data): array
    {
        return [
            'layer_order' => $data['layer_order'],
            'thickness' => $data['thickness'] ?? 0,
            'width' => $data['width'] ?? 0,
            'angle' => $data['angle'] ?? 0,
        ];
    }

    private function formatConflict($layup, $existing, array $incoming): array
    {
        return [
            'layup' => $layup->name,
            'existing' => [
                'id' => $existing->id,
                'layer_order' => $existing->layer_order,
                'thickness' => $existing->thickness,
                'width' => $existing->width,
                'angle' => $existing->angle,
            ],
            'incoming' => [
                'layer_order' => $incoming['layer_order'],
                'thickness' => $incoming['thickness'] ?? 0,
                'width' => $incoming['width'] ?? null,
                'angle' => $incoming['angle'] ?? null,
            ]
        ];
    }
}
