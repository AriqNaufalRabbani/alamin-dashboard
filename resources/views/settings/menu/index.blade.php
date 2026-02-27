@extends('layouts.template')

@section('styles')
    <style>
        /* Level badges */
        .lvl-badge { font-size: .72rem; padding: .22em .65em; border-radius: 20px; font-weight: 700; white-space: nowrap; }
        .lvl-1 { background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .lvl-2 { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .lvl-3 { background: #fef9c3; color: #854d0e; border: 1px solid #fde68a; }
        .lvl-4 { background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe; }

        /* Status pill */
        .status-pill { font-size: .73rem; padding: .2em .65em; border-radius: 20px; font-weight: 600; }

    </style>
@endsection

@section('title', 'Master Menu')

@section('bcActive', 'Master Menu')

@section('titleContent', 'Master Menu')

@section('content')

    <div class="content">
        <div class="pg-hdr">
            <div>
                <h1><i class="fa-solid fa-list"></i> Master Menu</h1>
                <p><i class="fa-regular fa-calendar"></i> Selasa, 09 Januari 2024 &nbsp;·&nbsp; <i
                        class="fa-solid fa-location-dot"></i> Jl. Sultan Agung No. 11-12, Jakarta Selatan</p>
            </div>
            <div class="hdr-act">
                {{-- <button class="btn btn-outline"><i class="fa-solid fa-download"></i> <span
                        class="lbl">Export</span></button> --}}
                <button class="btn btn-primary btn-sm" id="OpenAddModal">
                    <i class="fa-solid fa-plus"></i> <span class="lbl">Add New</span>
                    </button>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="menuTable" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Menu Name</th>
                            <th style="width:110px">Level</th>
                            <th>URL</th>
                            <th style="width:60px">Sort</th>
                            <th style="width:95px">Status</th>
                            <th style="width:130px" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/modules/settings/menu.js')
@endpush