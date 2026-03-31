@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;
    use Tech\Various\Content\Services\Editor\EditorTableHelper;

    $tableClass = EditorBlockHelper::getTableTypeClass($block);
    $anchorId = EditorBlockHelper::getAnchorId($block);
    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

<div @class([
        $tableClass,
        $marginClass => !empty($marginClass)
    ]) @if($anchorId) id="{{ $anchorId }}" @endif>
    <table class="table__table">
        <tbody>
        @foreach ($block['data']['rows'] as $row)
            <tr>
                @foreach ($row as $index => $col)
                    @if($col['display'])
                        @php
                            $cellClasses = EditorTableHelper::getCellClasses($col);
                        @endphp

                        @if($col['isHeader'])
                            <th {!! EditorTableHelper::getCellAttributesString($col, $block, $index) !!} @class($cellClasses)>
                                {!! $col['content'] !!}
                            </th>
                        @else
                            <td {!! EditorTableHelper::getCellAttributesString($col, $block, $index) !!} @class($cellClasses)>
                                {!! $col['content'] !!}
                            </td>
                        @endif
                    @endif
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
