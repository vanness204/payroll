@extends('layouts.admin')

@section('content')

<div class="p-6">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Pengguna
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola akun Admin, HR, Owner, Manager, dan Employee.
            </p>
        </div>

        <a
            href="{{ route('admin.users.create') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
        >
            + Tambah Pengguna
        </a>

    </div>


    {{-- Success --}}
    @if(session('success'))

        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Error --}}
    @if(session('error'))

        <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>

    @endif


    <div class="overflow-hidden rounded-xl bg-white shadow">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            No
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Nama
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Email
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Role
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Karyawan
                        </th>

                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200 bg-white">

                    @forelse($users as $user)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $loop->iteration }}
                            </td>


                            <td class="px-6 py-4">

                                <div class="font-medium text-gray-800">
                                    {{ $user->name }}
                                </div>

                            </td>


                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->email }}
                            </td>


                            <td class="px-6 py-4">

                                @php
                                    $roleLabels = [
                                        'admin' => 'Admin',
                                        'hr' => 'HR',
                                        'owner' => 'Owner',
                                        'manager' => 'Manager',
                                        'employee' => 'Employee',
                                    ];
                                @endphp

                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                    {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                                </span>

                            </td>


                            <td class="px-6 py-4 text-sm text-gray-600">

                                @if($user->employee)

                                    {{ $user->employee->name }}

                                @else

                                    <span class="text-gray-400">
                                        —
                                    </span>

                                @endif

                            </td>


                            <td class="px-6 py-4 text-right">

                                <a
                                    href="{{ route('admin.users.edit', $user) }}"
                                    class="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                                >
                                    Edit
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="px-6 py-8 text-center text-sm text-gray-500"
                            >
                                Belum ada pengguna.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
