<div style="font-family: Arial, sans-serif; font-size: 18px; color: #333; padding: 16px; text-align: center">
    <h1 style="text-align: center; margin-bottom:10px;">Your Broker Search is Done!</h1>

    <h3 style="font-size: 22px;">Here are the details:</h3>
    <ul style="list-style-type: none; padding: 0;">
        <li style="margin-bottom: 8px;"><strong>Broker:</strong> {{ $broker->legal_name }}</li>
        @isset($broker->dba_name)
            <li style="margin-bottom: 8px;"><strong>DBA Name:</strong> {{ $broker->dba_name }}</li>
        @endisset
        <li style="margin-bottom: 8px;"><strong>MC Number:</strong> {{ $broker->mc }}</li>
        @isset($broker->bonding_company)
            <li style="margin-bottom: 8px;"><strong>Bonding Company:</strong> {{ $broker->bonding_company }}</li>
        @endisset
    </ul>

    <div style="text-align: center; margin-top:28px; margin-bottom:28px;">
        <a href="#"
            style="display: inline-block; background-color: #333; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-size: 20px;">Click
            Here For More Info</a>
    </div>

    <p style="margin-bottom: 0px;">Thanks for using our service!</p>
    <p style="margin-top:5px">The {{ env('APP_NAME') }} team</p>
</div>
