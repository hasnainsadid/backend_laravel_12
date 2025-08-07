@extends('backend.layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-4">
        <div class="col">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Zones</p>
                            <h4 class="my-1">00</h4>
                        </div>
                        <div class="widgets-icons bg-light-danger text-danger ms-auto">
                            <i class='bx bxs-category'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Branches</p>
                            <h4 class="my-1">00</h4>
                        </div>
                        <div class="widgets-icons bg-light-warning text-warning ms-auto">
                            <i class='bx bxs-category'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Agents</p>
                            <h4 class="my-1">00</h4>
                        </div>
                        <div class="widgets-icons bg-light-success text-success ms-auto">
                            <i class='bx bxs-category'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Products</p>
                            <h4 class="my-1">00</h4>
                        </div>
                        <div class="widgets-icons bg-light-success text-success ms-auto">
                            <i class='bx bxs-box'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
