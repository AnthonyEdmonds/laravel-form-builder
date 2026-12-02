@props([
    'field',
    'noDay' => false,
    'noMonth' => false,
    'noYear' => false,
])

@php
    use Carbon\Carbon;

    $autocomplete = isset($field->autocomplete) === true
        ? $field->autocomplete
        : 'on';

    $dayName = "{$field->name}-day";
    $monthName = "{$field->name}-month";
    $yearName = "{$field->name}-year";

    if (is_a($field->value, Carbon::class) === true) {
        $day = $field->value->day;
        $month = $field->value->month;
        $year = $field->value->year;
    } else {
        $day = $field->value['day'] ?? null;
        $month = $field->value['month'] ?? null;
        $year = $field->value['year'] ?? null;
    }

    switch ($autocomplete) {
        case 'bday':
        case 'bday-day':
        case 'bday-month':
        case 'bday-year':
            $autocompleteDay = 'bday-day';
            $autocompleteMonth = 'bday-month';
            $autocompleteYear = 'bday-year';
            break;

        case 'cc-exp':
        case 'cc-exp-month':
        case 'cc-exp-year':
            $noDay = true;
            $autocompleteDay = '';
            $autocompleteMonth = 'cc-exp-month';
            $autocompleteYear = 'cc-exp-year';
            break;

        default:
            $autocompleteDay = $autocomplete;
            $autocompleteMonth = $autocomplete;
            $autocompleteYear = $autocomplete;
    }
@endphp

<input
    name="{{ $field->name }}"
    type="hidden"
    value="1"
/>

<div class="field is-grouped">
    @if($noDay !== true)
        <div class="control" style="width: 4rem;">
            <label
                class="label"
                for="{{ $field->id }}-day"
            >Day</label>

            <input
                class="input"
                id="{{ $field->id }}-day"
                inputmode="numeric"
                name="{{ $dayName }}"
                type="text"
                autocomplete="{{ $autocompleteDay }}"
                value="{{ old($dayName, $day) }}"
            />
        </div>
    @endif

    @if($noMonth !== true)
        <div class="control" style="width: 4rem;">
            <label
                class="label"
                for="{{ $field->id }}-month"
            >Month</label>

            <input
                class="input"
                id="{{ $field->id }}-month"
                inputmode="numeric"
                name="{{ $monthName }}"
                type="text"
                autocomplete="{{ $autocompleteMonth }}"
                value="{{ old($monthName, $month) }}"
            />
        </div>
    @endif

    @if($noYear !== true)
        <div class="control" style="width: 6rem;">
            <label
                class="label"
                for="{{ $field->id }}-year"
            >Year</label>

            <input
                class="input"
                id="{{ $field->id }}-year"
                inputmode="numeric"
                name="{{ $yearName }}"
                type="text"
                autocomplete="{{ $autocompleteYear }}"
                value="{{ old($yearName, $year) }}"
            />
        </div>
    @endif
</div>
