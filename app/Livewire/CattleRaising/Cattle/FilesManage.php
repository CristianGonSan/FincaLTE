<?php

namespace App\Livewire\CattleRaising\Cattle;

use App\Models\CattleRaising\Cattle;
use App\Traits\Livewire\SweetAlert2;
use App\Traits\SweetAlert2\Livewire\Toast;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

use Livewire\Attributes\Validate;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class FilesManage extends Component
{
    use WithFileUploads;
    use WithPagination;
    use Toast;

    public int $cattleId;
    public string $searchTerm = '';
    public int $perPage = 12;

    #[Validate(['uploadFiles' => 'max:10240'])]
    public $uploadFiles = [];


    public function mount(int $cattleId): void
    {
        $this->cattleId = $cattleId;
    }

    public function render(): View
    {
        $files = $this->getQuery()->paginate($this->perPage, ['*'], 'filePage');

        foreach ($files as $file) {
            $file->icon = $this->getIcon($file->mime_type);
        }

        return view('livewire.cattle-raising.cattle.files-manage', [
            'files' => $files
        ]);
    }

    public function search(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        $this->validate();

        if (empty($this->uploadFiles)) {
            $this->toastInfo('Seleccione algun archivo');
        } else {
            $cattle = Cattle::findOrFail($this->cattleId);

            foreach ($this->uploadFiles as $file) {
                $cattle->addMedia($file->getRealPath())
                    ->usingFileName($file->getClientOriginalName())
                    ->toMediaCollection('documents');
            }

            $this->uploadFiles = [];
            $this->toastSuccess('Archivos guardados');
            $this->dispatch('clearFiles');
        }
    }

    public function delete(int $id): void
    {
        $media = Media::findOrFail($id);
        $media->delete();

        $this->toastSuccess('Archivo eliminado');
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

    private function getQuery()
    {
        $files = Media::where('model_type', Cattle::class)
            ->orderBy('created_at', 'desc')
            ->where('model_id', $this->cattleId)
            ->where('collection_name', 'documents');

        if ($this->searchTerm) {
            $files->where('file_name', 'like', "%$this->searchTerm%");
        }

        return $files;
    }

    private function getIcon($mimeType): string
    {
        return match ($mimeType) {
            'application/pdf'
            => 'fa-solid fa-file-pdf',
            'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            => 'fa-solid fa-file-word',
            'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            => 'fa-solid fa-file-excel',
            'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'fa-solid fa-file-powerpoint',
            'image/png', 'image/jpeg', 'image/jpg'
            => 'fa-solid fa-file-image',
            'image/gif'
            => 'fa-solid fa-file-gif',
            'video/mp4', 'video/avi', 'video/quicktime', 'video/mpeg', 'video/webm'
            => 'fa-solid fa-file-video',
            'audio/mpeg', 'audio/wav', 'audio/ogg'
            => 'fa-solid fa-file-audio',
            'application/zip', 'application/x-rar-compressed'
            => 'fa-solid fa-file-zipper',
            'text/plain'
            => 'fa-solid fa-file-lines',
            'application/json', 'text/csv'
            => 'fa-solid fa-file-csv',
            default => 'fa-solid fa-file',
        };
    }
}
