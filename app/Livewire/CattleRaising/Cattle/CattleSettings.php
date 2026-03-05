<?php

namespace App\Livewire\CattleRaising\Cattle;

use App\Models\CattleRaising\Cattle;
use App\Traits\SweetAlert2\FlashToast;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\View\View;
use Livewire\Component;

class CattleSettings extends Component
{
    use Toast, FlashToast;

    public int $cattleId;


    public function mount(int $cattleId): void
    {
        $this->cattleId = $cattleId;
    }

    public function render(): View
    {
        return view('livewire.cattle-raising.cattle.cattle-settings', [
            'cattle' => $this->cattle()
        ]);
    }


    public function toggleEnabled(): void
    {
        $cattle = $this->cattle();

        $this->toastSuccess(
            $cattle->toggleEnabled() ?
                'Ejemplar habilitado' :
                'Ejemplar deshabilitado'
        );
    }

    public function delete(): void
    {
        $this->cattle()->delete();
        $this->flashToastSuccess('Ejemplar eliminado.');
        redirect()->route('cattle.index');
    }

    public function placeholder(): string
    {
        return <<<'HTML'
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                <p class="mt-3 text-muted">Cargando, por favor espere...</p>
            </div>
        HTML;
    }

    private function cattle(): Cattle
    {
        if ($this->cattle == null) {
            $this->cattle = Cattle::findOrFail($this->cattleId);
        }
        return $this->cattle;
    }

    private ?Cattle $cattle = null;
}
