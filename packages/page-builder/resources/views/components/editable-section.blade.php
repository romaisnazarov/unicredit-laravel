@php use Tech\Page\Builder\Services\Builder\Editable\EditableButtonContract; @endphp
@if($shouldRender)
    <div class="editable-section" data-section-id="{{ $sectionId ?? '' }}">
        <div class="section-actions">
            @php
                /**
                 * @var $buttons \Illuminate\Support\Collection<EditableButtonContract>
                 * */
            @endphp
            @foreach($buttons as $button)
                <a href="{{ $button->url() }}"
                   class="action-btn"
                   title="{{ $button->label() }}"
                   @if($button->target())
                       target="{{$button->target()}}"
                   @endif
                >
                    {{ $button->label() === 'Edit' ? '✎' : '⚙' }}
                </a>
            @endforeach
        </div>
        <div class="section-content">
            {{ $slot }}
        </div>
    </div>
    {{-- пам-пам-паммм --}}
    @pushonce('styles')
        <style>
            .editable-section {
                position: relative;
                border-radius: 6px;
                background: #fff;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                transition: all 0.3s ease;
                border: 1px solid transparent;
            }

            .editable-section:hover {
                border-color: #e0e0e0;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .section-actions {
                position: absolute;
                background: #fff;
                z-index: 999;
                top: 15px;
                left: 10px;
                display: flex;
                gap: 5px;
                opacity: 0;
                border-radius: 50%;
                transform: translateY(10px);
                transition: all 0.3s ease;
            }

            .editable-section:hover .section-actions {
                opacity: 1;
                transform: translateY(0);
                -webkit-box-shadow: 0px 0px 10px 10px rgba(247, 247, 247, 1);
                -moz-box-shadow: 0px 0px 10px 10px rgba(247, 247, 247, 1);
                box-shadow: 0px 0px 10px 10px rgba(247, 247, 247, 1);
            }

            .action-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 28px;
                height: 28px;
                background: #4a6ee0;
                color: white;
                border-radius: 50%;
                font-size: 14px;
                text-decoration: none;
                transition: all 0.2s ease;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .action-btn:hover {
                background: #3a5bd9;
                transform: scale(1.1);
            }

            .section-content {
                position: relative;
                z-index: 1;
            }
        </style>
    @endpushonce
@else
    {{ $slot }}
@endif
