<!-- Card: Delete Account -->
<div class="card card-danger">
    <div class="card-header">
        <h3 class="card-title">Delete Account</h3>
    </div>

    <div class="card-body">
        <p class="text-danger">
            Once your account is deleted, all of its resources and data will be permanently deleted.
            Before deleting your account, please download any data or information that you wish to retain.
        </p>

        <!-- Button trigger modal -->
        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#confirmDeleteAccount">
            Delete Account
        </button>
    </div>
</div>

<!-- Modal: Confirm Delete -->
<div class="modal fade" id="confirmDeleteAccount" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteAccountLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white" id="confirmDeleteAccountLabel">Confirm Account Deletion</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>
                        Are you sure you want to delete your account? This action is permanent.
                        Please enter your password to confirm.
                    </p>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                               placeholder="Password">
                        @error('password', 'userDeletion')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        Delete Account
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
