@if($info)
    @include($template, [
          'title' => $title ?? "",
          'info' => $info,
          'settings' => $settings ?? null
      ])
@endif

