<div style="font-family: Arial, sans-serif; font-size: 18px; color: #333; padding: 16px; text-align: center">
    <h1 style="text-align: center; margin-bottom:10px;">Your search is done!</h1>

    <h3 style="font-size: 24px; padding-bottom: 0px; margin-bottom: 6px;">Here are the details:</h3>
    <ul style="list-style-type: none; padding: 0; text-transform: capitalize; margin-top: 0px; padding-top: 0px;">
        <li style="margin-bottom: 8px;"><strong>Broker:</strong> {{ $broker->legal_name }}</li>
        @isset($broker->dba_name)
            <li style="margin-bottom: 8px; text-transform: capitalize;"><strong>DBA Name:</strong> {{ $broker->dba_name }}</li>
        @endisset
        <li style="margin-bottom: 8px;"><strong>MC Number:</strong> {{ $broker->mc }}</li>
        @isset($broker->bonding_company)
            <li style="margin-bottom: 8px; text-transform: capitalize;"><strong>Bond Company:</strong> {{ $broker->bonding_company }}</li>
        @endisset
    </ul>

    <div style="text-align: center; margin-top:28px; margin-bottom:28px;">
        <a href="{{route('broker.show', $broker->slug)}}"
            style="display: inline-block; background-color: #000; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-size: 20px;">Click
            Here For More Info</a>
    </div>

    <p style="font-size: 20px; margin-top:5px;">Sincerely, <br> The {{ env('APP_NAME') }} team</p>
</div>
