<section>
    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#confirmUserDeletionModal">
        <i class="fas fa-trash-alt mr-1"></i> Hapus Akun
    </button>

    <!-- Bootstrap Modal -->
    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" role="dialog" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title font-weight-bold text-gray-900" id="confirmUserDeletionModalLabel">
                            {{ __('Apakah Anda yakin ingin menghapus akun?') }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body pt-2">
                        <p class="small text-muted mb-4">
                            {{ __('Setelah akun dihapus, semua data akan hilang secara permanen. Silakan masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.') }}
                        </p>

                        <div class="form-group">
                            <label for="password" class="sr-only">{{ __('Kata Sandi') }}</label>
                            <input type="password" id="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="{{ __('Masukkan kata sandi untuk konfirmasi') }}" required>
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Batal') }}</button>
                        <button type="submit" class="btn btn-danger">
                            {{ __('Ya, Hapus Akun Saya') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
