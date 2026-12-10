@extends('form-builder::question')

@section('before-main')
    @yield('description')

    @empty($term)
    @else
        @empty($results)
            <x-govuk::p>No results found for "{{ $term }}"; try another search term.</x-govuk::p>
        @else
            <x-govuk::table
                caption="Which result would you like to select?"
                :data="$results"
            >
                @foreach($columns as $column)
                    <x-govuk::table-column label="{{ $column }}">
                        ~{{ $column }}
                    </x-govuk::table-column>
                @endforeach

                <x-govuk::table-column label="" numeric>
                    <x-govuk::form
                        :action="$selectLink"
                        method="POST"
                    >
                        <input type="hidden" name="{{ $attribute }}" value="~index" />
                        <x-govuk::button as-link>{{ $selectLabel }}</x-govuk::buttona>
                    </x-govuk::form>
                </x-govuk::table-column>
            </x-govuk::table>

            <x-govuk::section-break size="m" />
        @endempty
    @endempty
@endsection

@section('after-fields')
    <x-govuk::p small>You may search by:</x-govuk::p>
    <x-govuk::ul bulleted>
        @foreach($searchableFields as $field)
            <li class="govuk-body-s">{{ $field }}</li>
        @endforeach
    </x-govuk::ul>
@endsection
