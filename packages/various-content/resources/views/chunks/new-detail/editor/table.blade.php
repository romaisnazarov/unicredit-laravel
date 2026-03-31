<div class="overflow-x-scroll">
    <table>
        <tbody>
        @foreach ($block['data']['content'] as $row)
            @php($isHeading = $block['data']['withHeadings'] && $loop->first)
            <tr>
                @foreach ($row as $col)
                    @if($isHeading)
                        <th>{!! $col !!}</th>
                    @else
                        <td>{!! $col !!}</td>
                    @endif
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

