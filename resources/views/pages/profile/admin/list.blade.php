@extends('pages.profile.admin.home')

@section('home.page.content')
    <div>
        <h2>Administrators</h2>
        <div class="table-responsive mt-5">
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">User name</th>
                    <th scope="col">Name</th>
                    <th scope="col">Date Created</th>
                    <th scope="col">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($admins as $index => $admin)
                    <tr>
                        <td>{{ $admin->id }}</td>
                        <td>{{ $admin->username }}</td>
                        <td>{{ $admin->first_name }} {{ $admin->last_name }}</td>
                        <td>{{ $admin->created_at }}</td>
                        <td>
                            <div class="d-inline-block mr-2">
                                <b-btn v-b-modal.change_password{{ $index }}
                                       variant="btn-sm btn-outline-primary">
                                    Change password
                                </b-btn>
                                <b-modal id="change_password{{ $index }}"
                                         title="Change password">
                                    <form id="change_password_form{{ $index }}" method="post"
                                          action="{{route('admin.reset.password', ['user' => $admin->id])}}">
                                        @method('PUT')
                                        @csrf
                                        <div class="form-group">
                                            <label for="password{{ $index }}">Password</label>
                                            <input type="password" class="form-control" name="password"
                                                   id="password{{ $index }}" placeholder="Password">
                                        </div>
                                        <div class="form-group">
                                            <label for="re_password{{ $index }}">Re-enter Password</label>
                                            <input type="password" class="form-control" name="password_confirmation"
                                                   id="re_password{{ $index }}" placeholder="Re-enter Password">
                                        </div>
                                    </form>
                                    <div slot="modal-ok">
                                        <button type="submit" class="btn btn-sm btn-primary"
                                                form="change_password_form{{ $index }}">
                                            Submit
                                        </button>
                                    </div>
                                </b-modal>
                            </div>
                            <div class="d-inline-block">
                                <form action="{{ route('admin.delete', ['user' => $admin->id]) }}"
                                      method="post" id="delete_admin{{ $index }}">
                                    @method('DELETE')
                                    @csrf
                                </form>
                                <button type="submit" class="btn btn-outline-danger" form="delete_admin{{ $index }}">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="text-right">
            {{ $admins->links() }}
        </div>
    </div>
@endsection