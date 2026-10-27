<div class="mb-3">
    <div class="form-floating">
        <div class="form-control d-flex align-items-center flex-wrap gap-2" style="min-height: 58px; height: auto; padding-top: 0; padding-bottom: 0;">
            <div class="d-flex flex-wrap align-items-center w-100" style="margin-top: 25px; margin-bottom: 8px; gap: 6px;">
                <input type="radio"
                        class="btn-check"
                        name="{{ $name }}"
                        id="{{ $name }}_all"
                        value=""
                        wire:model.live="selected"
                        autocomplete="off">
                <label class="btn btn-sm btn-outline-secondary rounded transition-all"
                        for="{{ $name }}_all"
                        style="transition: all 0.2s ease; white-space: normal; text-align: center;">
                    <i class="ti ti-{{ $icnAll }} me-1"></i>
                    All
                </label>

                <input type="radio"
                        class="btn-check"
                        name="{{ $name }}"
                        id="{{ $name }}_true"
                        value="true"
                        wire:model.live="selected"
                        autocomplete="off">
                <label class="btn btn-sm btn-outline-secondary rounded transition-all"
                        for="{{ $name }}_true"
                        style="transition: all 0.2s ease; white-space: normal; text-align: center;">
                    <i class="ti ti-{{ $icnTrue }} me-1"></i>
                    {{ $trueLabel }}
                </label>

                <input type="radio"
                        class="btn-check"
                        name="{{ $name }}"
                        id="{{ $name }}_false"
                        value="false"
                        wire:model.live="selected"
                        autocomplete="off">
                <label class="btn btn-sm btn-outline-secondary rounded transition-all"
                        for="{{ $name }}_false"
                        style="transition: all 0.2s ease; white-space: normal; text-align: center;">
                    <i class="ti ti-{{ $icnFalse }} me-1"></i>
                    {{ $falseLabel }}
                </label>
            </div>
        </div>
        <label for="{{ $name }}">
            {{ $label }}
        </label>
    </div>
    <style>
      .btn-outline-secondary:hover {
          background-color: #f0f0f0;
          border-color: #b3b3b3;
          color: #1a1a1a;
          transform: translateY(-1px);
          box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      }

      .btn-check:checked + .btn-outline-secondary {
          background-color: #0d6dfde5 !important;
          border-color: #0d6efd !important;
          color: white !important;
          box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.5);
      }

      .btn-check:checked + .btn-outline-secondary:hover {
          background-color: #0d6dfde5 !important;
          border-color: #0a58ca !important;
          transform: translateY(-1px);
          box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.5);
      }

      .btn-outline-secondary {
          transition: all 0.2s ease-in-out !important;
      }

      .btn-outline-secondary:active {
          transform: scale(0.95) !important;
      }
  </style>
</div>
