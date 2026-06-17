<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 text-light py-2">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container-xl py-4">
        <div class="row">
            <div class="col-12">
                <div class="card card-custom p-4">
                    <div class="card-body text-slate-100">
                        {{ __("You're logged in!") }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
