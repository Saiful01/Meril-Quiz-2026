@extends('layouts.admin')
@section('content')
    {{--@can('applicant_create')
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-lg-12">
                <a class="btn btn-success" href="{{ route('admin.applicants.create') }}">
                    {{ trans('global.add') }} {{ trans('cruds.applicant.title_singular') }}
                </a>
            </div>
        </div>
    @endcan--}}

    @php

        $applicants = \App\Models\Applicant::select('name','phone', 'total_marks', 'time')
->orderBy('total_marks', 'DESC')
->orderBy('time', 'ASC')
->distinct('name')
->take(100)
->get();
    @endphp
    <div class="card">
        <div class="card-header text-center">
           <h1>LeaderBoard List</h1>

            <a target="_blank" href="/download-applicants" class="btn btn-success">Download All</a>
        </div>



        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Applicant">
                    <thead>
                    <tr>
                        <th>

                        </th>

                        <th>
                            Serial No
                        </th>
                        <th>
                            {{ trans('cruds.applicant.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.applicant.fields.phone') }}
                        </th>

                    </tr>
                    </thead>
                    <tbody>
                    @php($i=1)
                    @foreach($applicants as $key => $applicant)
                        <tr data-entry-id="{{ $applicant->id }}">
                            <td></td>
                            <td>
                                {{$i}}
                            </td>


                            <td>
                                {{ $applicant->name ?? '' }}
                            </td>
                            <td>
                                {{ $applicant->phone ?? '' }}
                            </td>

                        </tr>
                        @php($i++)
                    @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>



@endsection
@section('scripts')
    @parent
    <script>
        $(function () {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
            @can('applicant_delete')
            let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
            let deleteButton = {
                text: deleteButtonTrans,
                url: "{{ route('admin.applicants.massDestroy') }}",
                className: 'btn-danger',
                action: function (e, dt, node, config) {
                    var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
                        return $(entry).data('entry-id')
                    });

                    if (ids.length === 0) {
                        alert('{{ trans('global.datatables.zero_selected') }}')

                        return
                    }

                    if (confirm('{{ trans('global.areYouSure') }}')) {
                        $.ajax({
                            headers: {'x-csrf-token': _token},
                            method: 'POST',
                            url: config.url,
                            data: { ids: ids, _method: 'DELETE' }})
                            .done(function () { location.reload() })
                    }
                }
            }
            dtButtons.push(deleteButton)
            @endcan

            $.extend(true, $.fn.dataTable.defaults, {
                orderCellsTop: true,
                order: [[ 1, 'desc' ]],
                pageLength: 100,
            });
            let table = $('.datatable-Applicant:not(.ajaxTable)').DataTable({ buttons: dtButtons })
            $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
                $($.fn.dataTable.tables(true)).DataTable()
                    .columns.adjust();
            });

        })

    </script>
@endsection
