<div class="card m-3">
    <div class="card-header">
        <div class="card-title">
            <h3><span class="text-bold"> {{ translate($title) }}</span></h3>
        </div>
    </div>

    <div class="card-body card-responsive">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="" style="color:white;background:#198754; border-radius:2px; width:100%">
                    <tr>
                        <th scope="col">{{ translate('S.N') }}</th>
                        <th scope="col">{{ translate('Title') }}</th>
                        <th scope="col">{{ translate('Published Date') }}</th>
                        <th scope="col">{{ translate('Expiry Date') }}</th>
                        <th scope="col">{{ translate('Highlights') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $key => $item)
                        @if ($item->is_marquee == 1)
                            <tr>
                                <td>{{ translate($loop->iteration) }}
                                <td>{{ translate($item->title['eng']) }}</td>
                                <td>{{ translate(json_decode($item->published_date)->eng) }}</td>
                                <td>{{ translate(json_decode($item->expiry_date)->eng) }}</td>
                                <td>
                                    @if (!$item->is_marquee)
                                        <x-system.modal :input="[
                                            'route' => 'toggleMarqueeStatus',
                                            'title' => 'Add Date',
                                            'btn-title' => 'No',
                                            'btnColor' => 'danger',
                                            'primaryBtn' => 'Change',
                                            'method' => 'post',
                                            'id' => 'document-' . $item->id,
                                        ]">
                                            <x-slot name="body">
                                                <input type="hidden" name="modal_id" value="{{ $item->id }}">
                                                {{-- Returned Date --}}
                                                <div class="form-group row">
                                                    <label for="published_date_{{ $item->id }}"
                                                        class="col-sm-4">{{ translate(formatter('published_date')) }}
                                                        <span class="text text-danger">*</span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control np_date" name="published_date"
                                                            id="published_date_{{ $item->id }}"
                                                            value="{{ $item->id == old('modal_id') ? old('published_date') : $item->published_date ?? '' }}"
                                                            placeholder="YYYY-MM-DD" required>

                                                        <div class="text-start">
                                                            <span class="text text-danger date-error"></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="expiry_date_{{ $item->id }}"
                                                        class="col-sm-4">{{ translate(formatter('expiry_date')) }}
                                                        <span class="text text-danger">*</span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control np_date" name="expiry_date"
                                                            id="expiry_date_{{ $item->id }}"
                                                            value="{{ $item->id == old('modal_id') ? old('expiry_date') : $item->expiry_date ?? '' }}"
                                                            placeholder="YYYY-MM-DD" required>

                                                        <div class="text-start">
                                                            <span class="text text-danger date-error"></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <input type="hidden" name='document_id' value={{ $item->id }}>
                                                <input type="hidden" name='action' value="yes">
                                            </x-slot>
                                        </x-system.modal>
                                    @else
                                        <form action="{{ route('toggleMarqueeStatus') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name='action' value="no">

                                            <input type="hidden" name='document_id' value={{ $item->id }}>

                                            <button class="btn btn-success btn-sm">Yes</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @empty
                        {!! noDataFound(6) !!}
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
