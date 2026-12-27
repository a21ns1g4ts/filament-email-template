<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Services;

class UnlayerDesignCompiler
{
    /**
     * Compiles an Unlayer block-based design array into a responsive HTML email.
     *
     * @param  array<string, mixed>  $design
     */
    public function compile(array $design, ?string $title = null): string
    {
        $body = $this->arrayVal($design['body'] ?? null);
        $bodyValues = $this->arrayVal($body['values'] ?? null);

        $bgColor = $this->stringVal($bodyValues['backgroundColor'] ?? null, '#f1f5f9');
        $textColor = $this->stringVal($bodyValues['textColor'] ?? null, '#0f172a');
        $contentWidth = $this->stringVal($bodyValues['contentWidth'] ?? null, '600px');
        $rawFontFamily = $bodyValues['fontFamily'] ?? null;
        $fontFamily = is_array($rawFontFamily)
            ? $this->stringVal($rawFontFamily['value'] ?? null, 'Arial, Helvetica, sans-serif')
            : 'Arial, Helvetica, sans-serif';
        $pageTitle = e($title ?? (string) config('filament-email-template.brand.name', config('app.name', 'Email')));

        $rowsHtml = '';

        foreach ($this->arrayVal($body['rows'] ?? null) as $row) {
            $rowArray = $this->arrayVal($row);
            $rowValues = $this->arrayVal($rowArray['values'] ?? null);
            $rowBgColor = $this->stringVal($rowValues['backgroundColor'] ?? null, 'transparent');
            $colsBgColor = $this->stringVal($rowValues['columnsBackgroundColor'] ?? null, 'transparent');
            $rowPadding = $this->stringVal($rowValues['padding'] ?? null, '0px');

            $columnsHtml = '';
            $columns = $this->arrayVal($rowArray['columns'] ?? null);
            $colCount = max(count($columns), 1);
            $colWidthPercent = round(100 / $colCount, 2);

            foreach ($columns as $column) {
                $colArray = $this->arrayVal($column);
                $colValues = $this->arrayVal($colArray['values'] ?? null);
                $colBgColor = $this->stringVal($colValues['background'] ?? null, $this->stringVal($colValues['backgroundColor'] ?? null, $colsBgColor));
                $colPadding = $this->stringVal($colValues['padding'] ?? null, '0px');
                $colBorderRadius = $this->stringVal($colValues['borderRadius'] ?? null, '0px');
                $radiusCss = $colBorderRadius !== '0px' ? "border-radius:{$colBorderRadius};" : '';

                $contentsHtml = '';
                foreach ($this->arrayVal($colArray['contents'] ?? null) as $content) {
                    $contentArray = $this->arrayVal($content);
                    $type = $this->stringVal($contentArray['type'] ?? null, 'text');
                    $values = $this->arrayVal($contentArray['values'] ?? null);

                    $contentsHtml .= match ($type) {
                        'heading' => $this->renderHeading($values),
                        'button' => $this->renderButton($values),
                        'divider' => $this->renderDivider($values),
                        'image' => $this->renderImage($values),
                        'html' => $this->stringVal($values['html'] ?? null),
                        default => $this->renderText($values),
                    };
                }

                $columnsHtml .= <<<HTML
                    <td align="left" valign="top" width="{$colWidthPercent}%" class="stack-column" style="width:{$colWidthPercent}%;background:{$colBgColor};padding:{$colPadding};{$radiusCss}box-sizing:border-box;">
                        {$contentsHtml}
                    </td>
                HTML;
            }

            $rowsHtml .= <<<HTML
                <tr>
                    <td align="center" style="padding:{$rowPadding};background-color:{$rowBgColor};">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;">
                            <tr>
                                {$columnsHtml}
                            </tr>
                        </table>
                    </td>
                </tr>
            HTML;
        }

        return <<<HTML
            <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
            <html xmlns="http://www.w3.org/1999/xhtml" lang="pt-BR">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <title>{$pageTitle}</title>
                <style type="text/css">
                    body { margin: 0; padding: 0; background-color: {$bgColor}; font-family: {$fontFamily}; color: {$textColor}; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
                    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; }
                    img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
                    @media only screen and (max-width: 620px) {
                        .email-container { width: 100% !important; max-width: 100% !important; }
                        .stack-column { display: block !important; width: 100% !important; }
                    }
                </style>
            </head>
            <body style="margin:0;padding:0;background-color:{$bgColor};font-family:{$fontFamily};color:{$textColor};">
                <center>
                    <table role="presentation" class="email-container" width="{$contentWidth}" cellspacing="0" cellpadding="0" style="width:100%;max-width:{$contentWidth};margin:0 auto;border-collapse:collapse;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.06);background-color:#ffffff;">
                        {$rowsHtml}
                    </table>
                </center>
            </body>
            </html>
        HTML;
    }

    /**
     * Build a standard block-based Unlayer design JSON structure.
     *
     * @param  array<string, string>  $details
     * @return array<string, mixed>
     */
    public static function createStandardDesign(
        string $eyebrow,
        string $heading,
        string $intro,
        array $details = [],
        ?string $ctaLabel = null,
        ?string $ctaUrl = null,
        ?string $accentColor = null,
        ?string $accentSecondary = null,
        ?string $footerText = null,
    ): array {
        $accentColor ??= (string) config('filament-email-template.brand.accent_color', '#2563eb');
        $accentSecondary ??= (string) config('filament-email-template.brand.accent_secondary', '#0f172a');
        $footerText ??= (string) config(
            'filament-email-template.brand.footer_text',
            'Este e-mail foi enviado automaticamente. Se você não esperava esta mensagem, pode ignorá-la com segurança.'
        );

        $gradient = "linear-gradient(135deg, {$accentColor} 0%, {$accentSecondary} 100%)";

        $rows = [
            [
                'id' => 'row_header',
                'cells' => [1],
                'columns' => [
                    [
                        'id' => 'col_header',
                        'contents' => [
                            [
                                'id' => 'content_eyebrow',
                                'type' => 'text',
                                'values' => [
                                    'containerPadding' => '4px 0px',
                                    'color' => '#ffffff',
                                    'textAlign' => 'left',
                                    'lineHeight' => '130%',
                                    'text' => '<p style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; opacity: 0.85; margin: 0;">' . e($eyebrow) . '</p>',
                                ],
                            ],
                            [
                                'id' => 'content_heading',
                                'type' => 'heading',
                                'values' => [
                                    'containerPadding' => '12px 0px 0px',
                                    'headingType' => 'h1',
                                    'fontSize' => '26px',
                                    'color' => '#ffffff',
                                    'textAlign' => 'left',
                                    'lineHeight' => '120%',
                                    'text' => $heading,
                                ],
                            ],
                        ],
                        'values' => [
                            'backgroundColor' => $accentColor,
                            'background' => $gradient,
                            'padding' => '24px 28px',
                            'borderRadius' => '12px 12px 0 0',
                        ],
                    ],
                ],
                'values' => [
                    'backgroundColor' => 'transparent',
                    'columnsBackgroundColor' => 'transparent',
                    'padding' => '0px',
                ],
            ],
        ];

        $bodyContents = [
            [
                'id' => 'content_intro',
                'type' => 'text',
                'values' => [
                    'containerPadding' => '0px 0px 16px',
                    'color' => '#334155',
                    'textAlign' => 'left',
                    'lineHeight' => '170%',
                    'text' => $intro,
                ],
            ],
        ];

        if ($details !== []) {
            $tableRows = '';

            foreach ($details as $label => $value) {
                $tableRows .= '<tr><td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; color: #64748b; font-size: 13px;">' . e($label) . '</td><td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 13px; text-align: right; color: #0f172a;">' . $value . '</td></tr>';
            }

            $bodyContents[] = [
                'id' => 'content_details_table',
                'type' => 'text',
                'values' => [
                    'containerPadding' => '8px 0px',
                    'color' => '#0f172a',
                    'textAlign' => 'left',
                    'lineHeight' => '150%',
                    'text' => '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">' . $tableRows . '</table>',
                ],
            ];
        }

        $hasCta = $ctaLabel !== null && $ctaLabel !== '' && $ctaUrl !== null && $ctaUrl !== '';

        if ($hasCta) {
            $bodyContents[] = [
                'id' => 'content_cta_button',
                'type' => 'button',
                'values' => [
                    'containerPadding' => '24px 0px 8px',
                    'href' => [
                        'name' => 'web',
                        'values' => [
                            'href' => $ctaUrl,
                            'target' => '_blank',
                        ],
                    ],
                    'buttonColors' => [
                        'color' => '#ffffff',
                        'backgroundColor' => $accentColor,
                        'hoverColor' => '#ffffff',
                        'hoverBackgroundColor' => $accentSecondary,
                    ],
                    'fontSize' => '14px',
                    'fontWeight' => 700,
                    'textAlign' => 'left',
                    'lineHeight' => '120%',
                    'padding' => '12px 22px',
                    'borderRadius' => '10px',
                    'text' => '<span style="font-size: 14px; font-weight: 700;">' . e($ctaLabel) . '</span>',
                ],
            ];
        }

        $rows[] = [
            'id' => 'row_body',
            'cells' => [1],
            'columns' => [
                [
                    'id' => 'col_body',
                    'contents' => $bodyContents,
                    'values' => [
                        'backgroundColor' => '#ffffff',
                        'padding' => '28px',
                    ],
                ],
            ],
            'values' => [
                'backgroundColor' => 'transparent',
                'columnsBackgroundColor' => 'transparent',
                'padding' => '0px',
            ],
        ];

        $rows[] = [
            'id' => 'row_footer',
            'cells' => [1],
            'columns' => [
                [
                    'id' => 'col_footer',
                    'contents' => [
                        [
                            'id' => 'content_footer',
                            'type' => 'text',
                            'values' => [
                                'containerPadding' => '0px',
                                'color' => '#64748b',
                                'textAlign' => 'center',
                                'lineHeight' => '160%',
                                'text' => '<p style="margin:0;font-size:12px;color:#64748b;">' . e($footerText) . '</p>',
                            ],
                        ],
                    ],
                    'values' => [
                        'backgroundColor' => '#f8fafc',
                        'padding' => '16px 24px',
                    ],
                ],
            ],
            'values' => [
                'backgroundColor' => 'transparent',
                'columnsBackgroundColor' => 'transparent',
                'padding' => '0px',
            ],
        ];

        $textCount = 1 + ($details !== [] ? 1 : 0) + 1;

        return [
            'counters' => [
                'u_row' => count($rows),
                'u_column' => count($rows),
                'u_content_heading' => 1,
                'u_content_text' => $textCount,
                'u_content_button' => $hasCta ? 1 : 0,
            ],
            'body' => [
                'id' => 'u_body',
                'rows' => $rows,
                'values' => [
                    'textColor' => '#0f172a',
                    'backgroundColor' => '#f1f5f9',
                    'contentWidth' => '600px',
                    'fontFamily' => [
                        'label' => 'Arial',
                        'value' => 'Arial, Helvetica, sans-serif',
                    ],
                ],
            ],
            'schemaVersion' => 16,
        ];
    }

    /**
     * Fallback wrapper for legacy HTML-only templates that do not yet have a block design.
     *
     * @return array<string, mixed>
     */
    public static function designFromHtml(string $html): array
    {
        return [
            'counters' => [
                'u_row' => 1,
                'u_column' => 1,
                'u_content_html' => 1,
            ],
            'body' => [
                'id' => 'default-body',
                'rows' => [
                    [
                        'id' => 'default-row',
                        'cells' => [1],
                        'columns' => [
                            [
                                'id' => 'default-column',
                                'contents' => [
                                    [
                                        'id' => 'default-html',
                                        'type' => 'html',
                                        'values' => [
                                            'html' => $html,
                                            'containerPadding' => '24px',
                                        ],
                                    ],
                                ],
                                'values' => [
                                    'backgroundColor' => '',
                                    'padding' => '0px',
                                ],
                            ],
                        ],
                        'values' => [
                            'backgroundColor' => '',
                            'padding' => '0px',
                        ],
                    ],
                ],
                'values' => [
                    'backgroundColor' => '#ffffff',
                    'contentWidth' => '600px',
                    'fontFamily' => [
                        'label' => 'Arial',
                        'value' => 'Arial, Helvetica, sans-serif',
                    ],
                ],
            ],
            'schemaVersion' => 16,
        ];
    }

    /**
     * @param  array<string, mixed>  $values
     */
    protected function renderText(array $values): string
    {
        $text = $this->stringVal($values['text'] ?? null);
        $padding = $this->stringVal($values['containerPadding'] ?? null, '8px 0px');
        $color = $this->stringVal($values['color'] ?? null, 'inherit');
        $textAlign = $this->stringVal($values['textAlign'] ?? null, 'left');
        $lineHeight = $this->stringVal($values['lineHeight'] ?? null, '150%');

        return "<div style=\"padding:{$padding};color:{$color};text-align:{$textAlign};line-height:{$lineHeight};font-size:15px;\">{$text}</div>";
    }

    /**
     * @param  array<string, mixed>  $values
     */
    protected function renderHeading(array $values): string
    {
        $text = $this->stringVal($values['text'] ?? null);
        $tag = $this->stringVal($values['headingType'] ?? null, 'h2');
        $allowedTags = ['h1', 'h2', 'h3', 'h4'];
        if (! in_array($tag, $allowedTags, true)) {
            $tag = 'h2';
        }
        $padding = $this->stringVal($values['containerPadding'] ?? null, '8px 0px');
        $color = $this->stringVal($values['color'] ?? null, 'inherit');
        $fontSize = $this->stringVal($values['fontSize'] ?? null, '24px');
        $textAlign = $this->stringVal($values['textAlign'] ?? null, 'left');
        $lineHeight = $this->stringVal($values['lineHeight'] ?? null, '125%');

        return "<div style=\"padding:{$padding};text-align:{$textAlign};\">{$this->wrapHeading($tag, $text, $fontSize, $color, $lineHeight)}</div>";
    }

    /**
     * @param  array<string, mixed>  $values
     */
    protected function renderButton(array $values): string
    {
        $text = strip_tags($this->stringVal($values['text'] ?? null, 'Acessar'));
        $rawHref = $values['href'] ?? '#';
        $href = is_array($rawHref)
            ? $this->stringVal($this->arrayVal($rawHref['values'] ?? null)['href'] ?? null, '#')
            : $this->stringVal($rawHref, '#');
        $buttonColors = $this->arrayVal($values['buttonColors'] ?? null);
        $bgColor = $this->stringVal($buttonColors['backgroundColor'] ?? null, '#2563eb');
        $textColor = $this->stringVal($buttonColors['color'] ?? null, '#ffffff');
        $padding = $this->stringVal($values['padding'] ?? null, '12px 22px');
        $containerPadding = $this->stringVal($values['containerPadding'] ?? null, '16px 0px');
        $borderRadius = $this->stringVal($values['borderRadius'] ?? null, '8px');
        $fontSize = $this->stringVal($values['fontSize'] ?? null, '14px');
        $textAlign = $this->stringVal($values['textAlign'] ?? null, 'left');

        return <<<HTML
            <div style="padding:{$containerPadding};text-align:{$textAlign};">
                <a href="{$href}" target="_blank" style="display:inline-block;background-color:{$bgColor};color:{$textColor};padding:{$padding};border-radius:{$borderRadius};font-size:{$fontSize};font-weight:700;text-decoration:none;">{$text}</a>
            </div>
        HTML;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    protected function renderDivider(array $values): string
    {
        $padding = $this->stringVal($values['containerPadding'] ?? null, '12px 0px');
        $border = $this->arrayVal($values['border'] ?? null);
        $color = $this->stringVal($border['borderTopColor'] ?? null, '#e2e8f0');
        $width = $this->stringVal($border['borderTopWidth'] ?? null, '1px');
        $style = $this->stringVal($border['borderTopStyle'] ?? null, 'solid');

        return "<div style=\"padding:{$padding};\"><div style=\"border-top:{$width} {$style} {$color};width:100%;font-size:1px;line-height:1px;\">&nbsp;</div></div>";
    }

    /**
     * @param  array<string, mixed>  $values
     */
    protected function renderImage(array $values): string
    {
        $srcData = $values['src'] ?? null;
        $src = is_array($srcData) ? $this->stringVal($srcData['url'] ?? null) : $this->stringVal($srcData);
        if ($src === '') {
            return '';
        }
        $alt = e($this->stringVal($values['altText'] ?? null));
        $padding = $this->stringVal($values['containerPadding'] ?? null, '8px 0px');
        $textAlign = $this->stringVal($values['textAlign'] ?? null, 'center');

        return "<div style=\"padding:{$padding};text-align:{$textAlign};\"><img src=\"{$src}\" alt=\"{$alt}\" style=\"max-width:100%;height:auto;border:0;\" /></div>";
    }

    private function wrapHeading(string $tag, string $text, string $fontSize, string $color, string $lineHeight): string
    {
        return "<{$tag} style=\"margin:0;font-size:{$fontSize};color:{$color};line-height:{$lineHeight};font-weight:700;\">{$text}</{$tag}>";
    }

    /**
     * @return array<mixed>
     */
    private function arrayVal(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }

    private function stringVal(mixed $value, string $default = ''): string
    {
        return is_scalar($value) ? (string) $value : $default;
    }
}
