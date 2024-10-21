<div style="font-family: Arial, sans-serif; color: #000; padding: 16px; text-align: center">
    <h1 style="text-align: center; margin-bottom:10px;">There was a problem with your search for MC {{$mc}}</h1>

    <div style="text-align: center; margin-top:28px; margin-bottom:28px;">
        <p style="font-size: 24px;">
            <strong>Reason:</strong> {{$error}}
        </p>

        <a href="{{route('index')}}"
            style="display: inline-block; background-color: #000; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-size: 20px;">Click
            Here To Try Again</a>
    </div>
    
    <p style="font-size: 20px;">Sincerely, <br> The {{ env('APP_NAME') }} team</p>
</div>
