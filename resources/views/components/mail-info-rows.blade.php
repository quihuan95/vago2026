@props(['rows' => []])

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;font-size:14px;line-height:1.5;">
    @foreach ($rows as $row)
        <tr>
            <td style="padding:6px 12px 6px 0;vertical-align:top;color:#5b6b75;width:40%;">
                {{ $row['label'] ?? '' }}
            </td>
            <td style="padding:6px 0;vertical-align:top;color:#1f2933;font-weight:700;">
                {{ $row['value'] ?? '' }}
            </td>
        </tr>
    @endforeach
</table>
