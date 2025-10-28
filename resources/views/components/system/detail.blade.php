<div class="row">
    <div class="col-sm-3">
        <label for="name">{{ isset($input['label']) ? translate($input['label']) : '' }}</label>
    </div>
    <div class="col-sm-9">
        @if (isset($input['isLink']) && $input['isLink'] === true)
            <p>: &nbsp; &nbsp;
                {!! $input['value'] !!}
            </p>
        @elseif (isset($input['isBadge']) && $input['isBadge'] === true)
            <p>: &nbsp; &nbsp;
                {{ translate($input['value']) }}
            </p>
        @else
            <p>: &nbsp;
                &nbsp;{{ isset($input['value']) ? (isset($input['translate']) && $input['translate'] == false ? $input['value'] : translate($input['value'])) : '' }}
            </p>
        @endif
    </div>
</div>
