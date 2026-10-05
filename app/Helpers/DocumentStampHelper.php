<?php

use App\Models\Core\Settings\PdfDocumentSetting;

if (! function_exists('stampConfigKeys')) {
    function stampConfigKeys(): array
    {
        return ['preparer', 'reviewer', 'approver', 'receiver'];
    }
}

if (! function_exists('documentStampTypeKey')) {
    /**
     * Map an approver's type onto a stamp config key.
     * Accepts null because approvables.type is nullable and rows created
     * before that column existed have no type; those are hidden too.
     */
    function documentStampTypeKey(?string $type): ?string
    {
        return match ($type) {
            'preparer' => 'preparer',
            'reviewer', 'reviewed_by' => 'reviewer',
            'approver' => 'approver',
            'receiver' => 'receiver',
            default => null,
        };
    }
}

if (! function_exists('mergeStampConfig')) {
    /**
     * Pure merge of request overrides onto the settings template.
     * When $enabled is false every field is forced off regardless of overrides.
     */
    function mergeStampConfig(array $template, ?array $overrides, bool $enabled): array
    {
        if (! $enabled) {
            return array_fill_keys(stampConfigKeys(), false);
        }

        $config = [];

        foreach (stampConfigKeys() as $key) {
            if (array_key_exists($key, $overrides ?? [])) {
                $config[$key] = (bool) $overrides[$key];
                continue;
            }

            $config[$key] = (bool) ($template[$key] ?? true);
        }

        return $config;
    }
}

if (! function_exists('documentStampTemplate')) {
    /**
     * The organization's default field selection for a document type.
     * Every field defaults to true when no settings row exists.
     */
    function documentStampTemplate(string $documentType, ?int $organizationId = null): array
    {
        $organizationId ??= auser()->organization->id;

        $setting = PdfDocumentSetting::where('organization_id', $organizationId)
            ->where('document_type', $documentType)
            ->first();

        if (! $setting) {
            return array_fill_keys(stampConfigKeys(), true);
        }

        return [
            'preparer' => (bool) $setting->show_prepared_by,
            'reviewer' => (bool) $setting->show_reviewed_by,
            'approver' => (bool) $setting->show_approved_by,
            'receiver' => (bool) $setting->show_received_by,
        ];
    }
}

if (! function_exists('documentStampEnabled')) {
    /**
     * Normalise the stored global toggle to a strict boolean.
     *
     * A null value (column absent, or a row written before the column existed)
     * falls back to true, matching both the column's declared default and the
     * no-settings-row default. Without this the assignment into Livewire's
     * bool-typed property fatals, and a plain cast would silently read false.
     */
    function documentStampEnabled(mixed $value): bool
    {
        return $value === null ? true : (bool) $value;
    }
}

if (! function_exists('documentStampPreselected')) {
    /**
     * Whether the per-export stamp switch should start out checked for a
     * document type. This is the settings card's global toggle.
     *
     * It is a *default*, not a gate: the user can still switch the stamp on for
     * a specific document or export when this returns false. That is the whole
     * point of keeping it separate from the field selection.
     *
     * @param  string  $documentType  e.g. 'payment-requests'
     * @param  int|null  $organizationId  Defaults to the current user's org
     * @return bool  True when no settings row exists
     */
    function documentStampPreselected(string $documentType, ?int $organizationId = null): bool
    {
        $organizationId ??= auser()->organization->id;

        $setting = PdfDocumentSetting::where('organization_id', $organizationId)
            ->where('document_type', $documentType)
            ->first();

        if (! $setting) {
            return true;
        }

        return documentStampEnabled($setting->show_document_stamp);
    }
}

if (! function_exists('resolveStampConfig')) {
    /**
     * Resolve the field selection for one render.
     * Short-circuits when the switch is off so no settings query is issued.
     */
    function resolveStampConfig(
        string $documentType,
        ?int $organizationId,
        ?array $overrides,
        bool $enabled
    ): array {
        if (! $enabled) {
            return mergeStampConfig([], $overrides, false);
        }

        return mergeStampConfig(
            documentStampTemplate($documentType, $organizationId),
            $overrides,
            true
        );
    }
}

if (! function_exists('stampConfigFingerprint')) {
    /**
     * Short deterministic digest of a resolved config, for PDF cache keys.
     */
    function stampConfigFingerprint(array $config): string
    {
        $flags = '';

        foreach (stampConfigKeys() as $key) {
            $flags .= ! empty($config[$key]) ? '1' : '0';
        }

        return substr(md5($flags), 0, 8);
    }
}

if (! function_exists('stampFlag')) {
    /**
     * Coerce one posted stamp control to a real boolean.
     * The modal posts "0"/"1" strings; only a recognised falsy spelling is off.
     */
    function stampFlag($value): bool
    {
        return filter_var(
            $value,
            FILTER_VALIDATE_BOOLEAN,
            FILTER_NULL_ON_FAILURE
        ) !== false;
    }
}

if (! function_exists('stampOptionsFromFlatKeys')) {
    /**
     * Read the bulk export modal's flat stamp controls out of an options array.
     *
     * The bulk surface posts options[stamp] and options[stamp_<field>] in the
     * request BODY, so it cannot go through getPdfRequestOptions(): that reads
     * the query string, which belongs to the per-document surface. This is the
     * bridge between the two channels, and the only place the body is read.
     *
     * The switch is owned by the surface that renders it and starts on, so an
     * absent key means on; only an explicit off turns the stamp off. Absent
     * stamp_<field> keys are left out of the override set entirely so the
     * organization's settings template still supplies them.
     */
    function stampOptionsFromFlatKeys(array $options, bool $defaultEnabled = true): array
    {
        $overrides = [];

        foreach (stampConfigKeys() as $key) {
            if (! array_key_exists("stamp_{$key}", $options)) {
                continue;
            }

            $overrides[$key] = stampFlag($options["stamp_{$key}"]);
        }

        return [
            'enabled' => array_key_exists('stamp', $options)
                ? stampFlag($options['stamp'])
                : $defaultEnabled,
            'overrides' => $overrides,
        ];
    }
}

if (! function_exists('normalizeStampFlatKeys')) {
    /**
     * Rewrite the bulk modal's flat stamp controls in place as real booleans,
     * leaving every other option untouched. The export classes and
     * mergeStampConfig() consume these, so they must not stay as "0"/"1"
     * strings. Idempotent: a boolean survives a second pass unchanged.
     *
     * A control the modal did not send is left absent rather than defaulted.
     * The document type is not known here, and resolveStampConfigFromFlatKeys()
     * needs absence in order to apply the settings card's global toggle as the
     * default for that document type.
     */
    function normalizeStampFlatKeys(array $options): array
    {
        $parsed = stampOptionsFromFlatKeys($options);

        if (array_key_exists('stamp', $options)) {
            $options['stamp'] = $parsed['enabled'];
        }

        foreach ($parsed['overrides'] as $key => $value) {
            $options["stamp_{$key}"] = $value;
        }

        // The pre-template switch name; nothing reads it any more.
        unset($options['include_document_stamp']);

        return $options;
    }
}

if (! function_exists('normalizeStampOptions')) {
    /**
     * Boundary guard for the unvalidated `options` request input.
     *
     * normalizeStampFlatKeys() keeps its array parameter type, so a scalar
     * (e.g. ?options=foo) would otherwise raise a TypeError before its body
     * could act. Anything that is not an array is treated as no options.
     */
    function normalizeStampOptions(mixed $options): array
    {
        return is_array($options) ? $options : [];
    }
}

if (! function_exists('buildStampExportOptions')) {
    /**
     * Build the export modal's stamp controls for a document type.
     *
     * Acknowledgement receipts are signed off by a receiver rather than a
     * reviewer and approver, so they swap those two fields out. That rule
     * lives here instead of in a per-page ternary.
     *
     * @param  array  $template  Field defaults from documentStampTemplate()
     * @param  bool  $preselected  Starting state of the switch
     */
    function buildStampExportOptions(
        string $documentType,
        array $template,
        bool $preselected
    ): array {
        $field = fn (string $key, string $label): array => [
            'label' => $label,
            'default' => (bool) ($template[$key] ?? true),
        ];

        $options = [
            'stamp' => [
                'label' => 'Include Document Stamp',
                'default' => $preselected,
                'switch' => true,
            ],
            'stamp_preparer' => $field('preparer', 'Prepared by'),
        ];

        if ($documentType === 'acknowledgment-receipts') {
            $options['stamp_receiver'] = $field('receiver', 'Received by');

            return $options;
        }

        $options['stamp_reviewer'] = $field('reviewer', 'Reviewed by');
        $options['stamp_approver'] = $field('approver', 'Approved by');

        return $options;
    }
}

if (! function_exists('documentStampExportOptions')) {
    /**
     * The stamp controls for one document type's bulk export modal, read from
     * the organization's PDF settings.
     */
    function documentStampExportOptions(string $documentType): array
    {
        return buildStampExportOptions(
            $documentType,
            documentStampTemplate($documentType),
            documentStampPreselected($documentType)
        );
    }
}

if (! function_exists('resolveStampConfigFromFlatKeys')) {
    /**
     * Resolve one bulk export's stamp config for one document.
     *
     * @param  string|null  $documentType  Null when the model exposes no type;
     *                                     the field defaults are used, matching
     *                                     getPdfRequestOptions().
     */
    function resolveStampConfigFromFlatKeys(
        ?string $documentType,
        ?int $organizationId,
        array $options
    ): array {
        // An absent switch means the settings card's global toggle decides,
        // which can only be read once the document type is known.
        $defaultEnabled = ($documentType === null || $documentType === '')
            ? true
            : documentStampPreselected($documentType, $organizationId);

        $parsed = stampOptionsFromFlatKeys($options, $defaultEnabled);

        if ($documentType === null || $documentType === '') {
            return mergeStampConfig(
                array_fill_keys(stampConfigKeys(), true),
                $parsed['overrides'],
                $parsed['enabled']
            );
        }

        return resolveStampConfig(
            $documentType,
            $organizationId,
            $parsed['overrides'],
            $parsed['enabled']
        );
    }
}

if (! function_exists('applyStampConfigToViewData')) {
    /**
     * Hand the stamp partial the resolved config instead of the raw flat
     * controls, so the PDF view never receives a stack of bare "0"/"1" strings
     * it does not read. Every other view variable, including the entity and
     * viewType keys, is preserved.
     */
    function applyStampConfigToViewData(array $viewData, array $stampConfig): array
    {
        unset($viewData['stamp'], $viewData['include_document_stamp']);

        foreach (stampConfigKeys() as $key) {
            unset($viewData["stamp_{$key}"]);
        }

        $viewData['stampConfig'] = $stampConfig;

        return $viewData;
    }
}
