@if (str_contains($renderedHtml, '<!DOCTYPE') || str_contains($renderedHtml, '<html'))
    {!! $renderedHtml !!}
@else
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html
        xmlns="http://www.w3.org/1999/xhtml"
        lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    >
        <head>
            <title>{{ config('app.name') }}</title>
            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0"
            />
            <meta
                http-equiv="Content-Type"
                content="text/html; charset=UTF-8"
            />
            <meta
                name="color-scheme"
                content="light"
            />
            <meta
                name="supported-color-schemes"
                content="light"
            />
            <style>
                body {
                    -webkit-text-size-adjust: none;
                    background-color: #f1f5f9;
                    color: #334155;
                    height: 100%;
                    line-height: 1.5;
                    margin: 0;
                    padding: 0;
                    width: 100% !important;
                    font-family:
                        -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial,
                        sans-serif;
                }

                .wrapper {
                    background-color: #f1f5f9;
                    margin: 0;
                    padding: 0;
                    width: 100%;
                }

                .inner-body {
                    background-color: #ffffff;
                    border-radius: 16px;
                    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
                    margin: 0 auto;
                    overflow: hidden;
                    padding: 0;
                    max-width: 600px;
                    width: 100%;
                }

                @media only screen and (max-width: 640px) {
                    .wrapper {
                        padding: 12px 8px !important;
                    }
                    .inner-body {
                        width: 100% !important;
                        border-radius: 8px !important;
                    }
                }
            </style>
        </head>
        <body>
            <table
                class="wrapper"
                width="100%"
                cellpadding="0"
                cellspacing="0"
                role="presentation"
            >
                <tr>
                    <td align="center">
                        <table
                            class="inner-body"
                            width="600"
                            cellpadding="0"
                            cellspacing="0"
                            role="presentation"
                        >
                            <tr>
                                <td>{!! $renderedHtml !!}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
    </html>
@endif
