<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if($customer)
                        <p><strong>Nama:</strong> {{ $customer->nama_customer }}</p>
                        <p><strong>No HP:</strong> {{ $customer->no_hp }}</p>
                        <p><strong>Alamat:</strong> {{ $customer->alamat }}</p>
                    @else
                        <p>Belum ada data customer</p>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>