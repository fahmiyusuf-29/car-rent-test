<div>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Data Mobil</h6>
                        <div class="col-md-4">
                            <input type="text" class="form-control" wire:model.live="search" placeholder="🔍 Cari mobil berdasarkan merk, model, nopol, atau jenis...">
                        </div>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">No Polisi</th>
                                <th scope="col">Mobil</th>
                                <th scope="col">Jenis</th>
                                <th>Harga/Hari</th>
                                <th>Foto</th>
                                <th>
                                    Proses
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mobil as $data)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $data->nopolisi }}</td>
                                    <td>
                                        <strong>{{ $data->merk }} {{ $data->model }}</strong><br>
                                        <small class="text-muted">
                                            {{ $data->year }} {{ $data->trim ? '| ' . $data->trim : '' }}
                                        </small><br>
                                        @if($data->engine)
                                            <small class="badge bg-secondary">{{ $data->engine }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ strtoupper($data->jenis) }}</span>
                                    </td>
                                    <td>Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $imagePath = public_path('storage/mobil/' . $data->foto);
                                            $imageExists = file_exists($imagePath) && filesize($imagePath) > 100;
                                        @endphp

                                        @if($imageExists)
                                            <img src="{{ asset('storage/mobil/' . $data->foto) }}"
                                                 style="width: 150px; height: 100px; object-fit: cover; border-radius: 8px;"
                                                 alt="{{ $data->merk }}">
                                        @else
                                            <div style="width: 150px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                                        border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; text-align: center; padding: 10px;">
                                                {{ $data->merk }}<br>{{ $data->model }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm"
                                            wire:click="edit({{ $data->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="edit">
                                            <span wire:loading.remove wire:target="edit">Edit</span>
                                            <span wire:loading wire:target="edit">Loading...</span>
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete({{ $data->id }}, '{{ $data->merk }} {{ $data->model }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="destroy">
                                            <span wire:loading.remove wire:target="destroy">Delete</span>
                                            <span wire:loading wire:target="destroy">Deleting...</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <strong>Data Mobil Belum Ada!</strong><br>
                                        <small class="text-muted">Klik tombol "Tambah" untuk menambahkan mobil baru</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $mobil->links() }}
                    <button wire:click="create()" class="btn btn-primary">Tambah</button>

                </div>
            </div>
        </div>
    </div>
    @if ($addPage)
        @include('mobil.create')
    @endif
    @if ($editPage)
        @include('mobil.edit')
    @endif

    <!-- Custom Delete Confirmation Modal -->
    <div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 9999; backdrop-filter: blur(5px);">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5); max-width: 450px; width: 90%; animation: modalSlideIn 0.3s ease-out;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);">
                    <svg width="40" height="40" fill="white" viewBox="0 0 24 24">
                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 style="color: #fff; font-size: 24px; font-weight: 600; margin-bottom: 10px;">Delete Car?</h3>
                <p style="color: #94a3b8; font-size: 16px; margin: 0;">Are you sure you want to delete</p>
                <p id="carName" style="color: #60a5fa; font-size: 18px; font-weight: 600; margin: 10px 0 0 0;"></p>
            </div>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="closeDeleteModal()" style="flex: 1; padding: 12px 24px; background: #475569; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(71, 85, 105, 0.3);" onmouseover="this.style.background='#64748b'" onmouseout="this.style.background='#475569'">
                    Cancel
                </button>
                <button id="confirmDeleteBtn" style="flex: 1; padding: 12px 24px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }
    </style>

    <script>
        let deleteCarId = null;

        function confirmDelete(id, carName) {
            deleteCarId = id;
            document.getElementById('carName').textContent = carName;
            document.getElementById('deleteModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            deleteCarId = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deleteCarId) {
                @this.call('destroy', deleteCarId);
                closeDeleteModal();
            }
        });

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</div>
