<?php

namespace App\Livewire\Admin;

use App\Models\DokumenPpid;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class ManagePpid extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $filterKategori = '';
    
    // Form fields
    public $dokumenId;
    public $nama_dokumen = '';
    public $deskripsi = '';
    public $kategori = 'lainnya';
    public $file;
    public $tanggal_upload;
    
    public $showModal = false;
    public $isEditing = false;

    protected $queryString = ['search', 'filterKategori'];

    public function mount()
    {
        $this->tanggal_upload = now()->format('Y-m-d');
    }

    public function render()
    {
        $dokumen = DokumenPpid::query()
            ->when($this->search, function($query) {
                $query->where('nama_dokumen', 'like', '%' . $this->search . '%')
                      ->orWhere('deskripsi', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterKategori, function($query) {
                $query->where('kategori', $this->filterKategori);
            })
            ->latest('tanggal_upload')
            ->paginate(10);

        return view('livewire.admin.manage-ppid', [
            'dokumen' => $dokumen,
            'kategoris' => ['peraturan', 'keuangan', 'perencanaan', 'lainnya'],
        ]);
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->isEditing = false;
    }

    public function edit($id)
    {
        $dokumen = DokumenPpid::findOrFail($id);
        
        $this->dokumenId = $dokumen->id;
        $this->nama_dokumen = $dokumen->nama_dokumen;
        $this->deskripsi = $dokumen->deskripsi;
        $this->kategori = $dokumen->kategori;
        $this->tanggal_upload = $dokumen->tanggal_upload->format('Y-m-d');
        
        $this->showModal = true;
        $this->isEditing = true;
    }

    public function save()
    {
        $this->validate([
            'nama_dokumen' => 'required|min:5|max:255',
            'deskripsi' => 'nullable|max:500',
            'kategori' => 'required|in:peraturan,keuangan,perencanaan,lainnya',
            'file' => $this->isEditing ? 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240' : 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'tanggal_upload' => 'required|date',
        ]);

        $data = [
            'nama_dokumen' => $this->nama_dokumen,
            'deskripsi' => $this->deskripsi,
            'kategori' => $this->kategori,
            'tanggal_upload' => $this->tanggal_upload,
        ];

        if ($this->file) {
            $path = $this->file->store('ppid', 'public');
            $data['file_path'] = $path;
            $data['file_type'] = $this->file->getClientOriginalExtension();
            $data['file_size'] = $this->file->getSize();
        }

        if ($this->isEditing) {
            $dokumen = DokumenPpid::findOrFail($this->dokumenId);
            
            // Delete old file if new file uploaded
            if ($this->file && $dokumen->file_path) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            
            $dokumen->update($data);
            session()->flash('message', 'Dokumen berhasil diupdate!');
        } else {
            DokumenPpid::create($data);
            session()->flash('message', 'Dokumen berhasil diupload!');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function delete($id)
    {
        $dokumen = DokumenPpid::findOrFail($id);
        
        // Delete file from storage
        if ($dokumen->file_path) {
            Storage::disk('public')->delete($dokumen->file_path);
        }
        
        $dokumen->delete();
        session()->flash('message', 'Dokumen berhasil dihapus!');
    }

    public function download($id)
    {
        $dokumen = DokumenPpid::findOrFail($id);
        $dokumen->incrementDownloads();

        // Sanitize filename to avoid Symfony HeaderUtils InvalidArgumentException
        $safeFileName = preg_replace('/[\\\\\/]/', '_', $dokumen->nama_dokumen);
        return Storage::disk('public')->download($dokumen->file_path, $safeFileName . '.' . $dokumen->file_type);
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'dokumenId', 'nama_dokumen', 'deskripsi', 
            'kategori', 'file'
        ]);
        $this->tanggal_upload = now()->format('Y-m-d');
        $this->resetValidation();
    }
}
