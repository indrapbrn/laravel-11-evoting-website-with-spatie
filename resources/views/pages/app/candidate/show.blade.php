@extends('layouts.app')

@section('title', $candidate->name)

@section('content')
    <div class="row">
        <div class="col-md-12">
            <a href="{{ route('app.candidate.index') }}" class="btn btn-danger mb-3">Back</a>
        </div>

        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $candidate->name }}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Name</th>
                                <td>{{ $candidate->name }}</td>
                            </tr>

                            <tr>
                                <th>Permission</th>
                                <td>
                                    <ul>
                                        @foreach ($candidate->permissions as $permission)
                                            <li>{{ $permission->name }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
