@extends('components.layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-10 text-center ">How It Works</h1>
        <div class="flex justify-center">
            <div class="space-y-10 text-xl">
                <div id="what-does-it-do" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">What does Broker Pay Me do?</h3>
                    <p>Broker Pay Me helps you find a broker’s bond information from the FMCSA. If a broker hasn’t paid you, you can use this info to file a claim against their <strong>$75,000 bond</strong>.</p>
                </div>
                <div id="how-to-use" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">How do I use Broker Pay Me?</h3>
                    <p class="mb-2">Easy!</p>
                    <ol class="list-decimal pl-8 space-y-3">
                        <li>Enter the broker’s MC number.</li>
                        <li>We’ll pull up the broker’s bond info from the FMCSA.</li>
                        <li>Use that info to file a claim.</li>
                    </ol>
                </div>
                <div id="how-to-file-claim" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">How do I file a claim?</h3>
                    <p>After you get the bond info, <strong>contact the bonding company</strong> and file a claim. We give you the details you need to get started.</p>
                </div>
                <div id="what-is-a-bond" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">What is a bond?</h3>
                    <p>A bond is like insurance for brokers. If they don’t pay you, their bond is used to cover what you’re owed, up to $75,000.</p>
                </div>
                <div id="broker-out-of-business" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">What if the broker went out of business?</h3>
                    <p>If the broker is out of business, you need to <strong>sue the shipper, receiver, and or customer</strong>. Whoever hired the broker.</p>
                    <p class="mt-3">Use the BOL to contact the shipper/receiver/customer. If there is no phone number, you can find it by putting the <strong>address in Google Maps</strong>.</p>
                </div>
                <div id="how-much-can-i-claim" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">How much can I claim?</h3>
                    <p>Up to $75,000. If there are a bunch of other claims that equal more than $75,000 you will get a percentage. For example, you have a $5,000 claim and the total claims are $100,000. You will get 75% or $3,750.</p>
                </div>
                <div id="claim-denied" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">What if my claim was denied?</h3>
                    <p>Most bonds don't cover intrastate loads (TX to TX) or some commodities like produce. You will have to sue the broker/shipper/receiver <a class="underline" href="#">click here to learn more.</a></p>
                </div>
                <div id="is-it-too-late" class="shadow-xl p-4 rounded-md">
                    <h3 class="font-bold mb-2">Is it too late?</h3>
                    <p>You have <strong>30 days</strong> after the bond cancels to file a claim. If it's past that you should still contact the bonding company, but there is no guarantee you'll get paid.</p>
                    <p class="mt-2">You can sue the shipper, receiver, and or customer up to <strong>18 months after you hauled the load</strong>.</p>
                </div>
                <div id="how-long-to-get-paid" class="shadow-xl p-4 rounded-md">
                    <h3 class="font-bold mb-2">How Long Does It Take To Get Paid By The Bond?</h3>
                    <p>Between 10-90 days, <strong>usually 60</strong>.</p>
                </div>
                <div id="carrier-no-pay" class="shadow-xl p-4 rounded-md">
                    <h3 class="font-bold mb-2">What if a trucking company didn't pay you?</h3>
                    <p>Unfortunately trucking companies do not have a bond.</p>
                </div>
                <div id="is-it-free" class="shadow-xl p-4 rounded-md">
                    <h3 class="font-bold mb-2">Is Broker Pay Me free?</h3>
                    <p>Yes, <strong>it's completely free!</strong></p>
                </div>
                <div id="can-i-do-it-myself" class="shadow-xl p-6 rounded-md">
                    <h3 class="font-bold mb-2">Can I find this info myself?</h3>
                    <p>Yes, but we make it faster. You could look it up on the <a class="underline" href="https://safer.fmcsa.dot.gov/CompanySnapshot.aspx" target="_blank">FMCSA website</a>, but Broker Pay Me gets the info for you in one quick search.</p>
                </div>
            </div>
        </div>

        <a href="{{route('index')}}" class="block text-center mt-10 w-full mx-auto bg-primary-600 text-white text-lg py-3 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">Try Now</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const url = new URL(window.location.href);
            const id = url.hash.substring(1); // Get the ID from the URL hash
            if (id) {
            const element = document.getElementById(id);
            if (element) {
                const yOffset = -window.innerHeight * 0.2; // 20% below the top of the screen
                element.style.backgroundColor = '#bfdbfe'; // Highlight with blue-200 background
                const y = element.getBoundingClientRect().top + window.pageYOffset + yOffset;
                window.scrollTo({ top: y, behavior: 'auto' });
            }
            }
        });
    </script>
@endsection