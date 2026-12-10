@extends('form-builder::question')

@section('before-main')
    @yield('description')

    @empty($term)
    @else
        @empty($results)
            <p>No results found for "{{ $term }}"; try another search term.<p>
        @else
            <table>
                <caption>Which result would you like to select?</caption>

                <thead>
                    <tr>
                        @foreach($columns as $column)
                            <th>{{ $column }}"</th>
                        @endforeach
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($results as $key => $result)
                        <tr>
                            @foreach($result as $value)
                                <td>{{ $value }}</td>
                            @endforeach

                            <td>
                                <form
                                    action="{{ $selectLink }}"
                                    enctype="multipart/form-data"
                                    method="POST"
                                >
                                    <input type="hidden" name="{{ $attribute }}" value="{{ $key }}" />
                                    <button>{{ $selectLabel }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <hr />
        @endempty
    @endempty
@endsection

@section('after-fields')
    <p>You may search by:</p>
    <ul>
        @foreach($searchableFields as $field)
            <li>{{ $field }}</li>
        @endforeach
    </ul>
@endsection
