<div class="table">
    <table class="table__table">
        <tbody>
        @foreach ($block['data']['content'] as $row)
            @php($isHeading = $block['data']['withHeadings'] && $loop->first)
            <tr>
                @foreach ($row as $col)
                    @if($isHeading)
                        <th><b>{!! html_entity_decode($col) !!}</b></th>
                    @else
                        <td>{!! html_entity_decode($col) !!}</td>
                    @endif
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

