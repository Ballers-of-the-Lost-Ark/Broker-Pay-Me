@extends('components.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
      <h1 class="text-3xl font-bold mb-10 text-center ">Privacy Policy</h1>
      <p>Effective Date: 10/10/24</p>

      <p>At Broker Pay Me ("we," "us," or "our"), accessible via <a href="{{env('APP_URL')}}" class="text-blue-500">{{env('APP_URL')}}</a>, we are committed to protecting and respecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal data when you use our website and services, in compliance with the General Data Protection Regulation (GDPR).</p>

      <h2 class="text-2xl mt-6">1. Information We Collect</h2>
      <p>We collect and process the following personal data to provide our services effectively:</p>
      <ul class="list-disc list-inside">
            <li>Email Address: Used for account creation, communication, notifications, and service-related updates.</li>
            <li>Role (e.g., Broker, Carrier, etc.): Collected to personalize and tailor our services based on your specific needs.</li>
            <li>IP Address: Automatically collected for security purposes, fraud prevention, and analytics.</li>
            <li>Search Terms: Collected to facilitate searches and enhance the relevance of results provided from our queries to the Federal Motor Carrier Safety Administration (FMCSA).</li>
            <li>FMCSA Data: While we query and retrieve information from FMCSA's public records, this data is external to our systems and does not constitute personal data as defined under GDPR.</li>
      </ul>
      <p>In addition, we may collect other technical and usage data, such as browser type, device information, and interaction data through cookies, for site functionality and user experience improvement.</p>

      <h2 class="text-2xl mt-6">2. Legal Basis for Data Processing</h2>
      <p>We process your personal data on the following legal grounds:</p>
      <ul class="list-disc list-inside">
            <li>Consent: When you create an account or sign up for our services, you provide consent for us to process your email address and role for communication and personalization purposes.</li>
            <li>Legitimate Interests: We process IP addresses and search terms for security, fraud detection, and service improvement. We rely on legitimate interests to perform essential business operations.</li>
            <li>Contractual Necessity: Processing is required to provide you with the services you request, such as retrieving data from FMCSA based on your search terms.</li>
      </ul>

      <h2 class="text-2xl mt-6">3. How We Use Your Information</h2>
      <p>We use your personal data for the following purposes:</p>
      <ul class="list-disc list-inside">
            <li>Service Delivery: To provide accurate and tailored results based on your search queries and role, including queries to FMCSA.</li>
            <li>Account Management: To maintain and manage your account, facilitate sign-ins, and provide support.</li>
            <li>Communication: To send service-related notifications, updates, and responses to your inquiries.</li>
            <li>Analytics: To analyze website usage, identify trends, and improve the performance and features of our services.</li>
            <li>Security: To safeguard our website from unauthorized access, fraud, and malicious activities by tracking IP addresses and monitoring user interactions.</li>
      </ul>

      <h2 class="text-2xl mt-6">4. Data Accuracy</h2>
      <p>Please note that while we retrieve data from publicly available sources such as FMCSA, we cannot guarantee its accuracy. The information obtained may not always reflect the latest data or updates, and we encourage users to verify any critical information independently.</p>

      <h2 class="text-2xl mt-6">5. Data Sharing and Disclosure</h2>
      <p>We do not sell or rent your personal data to third parties. However, we may share your data under the following circumstances:</p>
      <ul class="list-disc list-inside">
            <li>Service Providers: We work with third-party vendors who provide essential services, including web hosting, data storage, email communication, payment processing, and analytics. These providers are subject to strict confidentiality obligations and are only permitted to use your data as instructed by us.</li>
      </ul>
      <p>Examples of service providers we may work with:</p>
      <ul class="list-disc list-inside">
            <li>Hosting Providers: For secure storage and operation of our website and databases.</li>
            <li>Email Service Providers: To send transactional and marketing emails.</li>
            <li>Analytics Providers: To track and improve user engagement and site functionality.</li>
      </ul>
      <p>Legal Compliance: We may disclose personal data when required by law or in response to lawful requests by public authorities, including to meet national security or law enforcement requirements.</p>
      <p>Business Transfers: In the event of a merger, acquisition, or asset sale, your personal data may be transferred as part of that transaction. You will be notified if your data becomes subject to a different privacy policy.</p>
      <p>Third-Party Websites: Our site may contain links to third-party websites, such as FMCSA. These websites operate independently from us, and we are not responsible for their privacy practices. We encourage you to review their privacy policies.</p>

      <h2 class="text-2xl mt-6">6. Data Retention</h2>
      <p>We retain personal data only as long as necessary to fulfill the purposes outlined in this Privacy Policy or as required by law. Specifically:</p>
      <p>Email and Role Information: Retained for the duration of your account and for up to three (3) years after your last interaction with our services, unless required for longer by law or for legitimate business purposes.</p>
      <p>IP Address and Search Terms: Retained for three (3) years from the date of collection for security, fraud prevention, and analytics purposes.</p>
      <p>Once the retention period expires, we will securely delete or anonymize your personal data.</p>

      <h2 class="text-2xl mt-6">7. Data Security</h2>
      <p>We implement a variety of security measures to protect your personal data from unauthorized access, disclosure, alteration, and destruction. These measures include:</p>
      <ul class="list-disc list-inside">
            <li>Encryption: Your data is encrypted during transmission using secure socket layer (SSL) technology.</li>
            <li>Access Controls: We restrict access to personal data to authorized personnel only, and these individuals are subject to confidentiality obligations.</li>
            <li>Regular Security Audits: We perform regular security reviews and vulnerability assessments to ensure ongoing protection.</li>
      </ul>
      <p>While we strive to use commercially acceptable means to protect your personal data, no method of transmission over the Internet or electronic storage is 100% secure, and we cannot guarantee absolute security.</p>

      <h2 class="text-2xl mt-6">8. Your Rights Under GDPR</h2>
      <p>Under the GDPR, users in the European Economic Area (EEA) have the following rights regarding their personal data:</p>
      <ul class="list-disc list-inside">
            <li>Right of Access: You have the right to request access to the personal data we hold about you, including obtaining a copy of your data.</li>
            <li>Right to Rectification: You can ask us to correct any inaccurate or incomplete personal data.</li>
            <li>Right to Erasure (Right to be Forgotten): You can request that we delete your personal data, subject to certain legal obligations.</li>
            <li>Right to Restriction of Processing: You can request that we limit the processing of your data in certain circumstances.</li>
            <li>Right to Data Portability: You can request a copy of your personal data in a structured, machine-readable format and have it transferred to another service provider.</li>
            <li>Right to Object: You have the right to object to the processing of your personal data for direct marketing purposes or for legitimate interests.</li>
            <li>Right to Withdraw Consent: Where processing is based on your consent, you have the right to withdraw it at any time.</li>
      </ul>
      <p>To exercise any of these rights, please contact us at [Insert Contact Email]. We will respond to your request within 30 days, in compliance with GDPR requirements.</p>

      <h2 class="text-2xl mt-6">9. International Transfers</h2>
      <p>Your personal data may be transferred to and processed in countries outside of the European Economic Area (EEA), including countries that may not have data protection laws equivalent to those in the EEA. In such cases, we will ensure that appropriate safeguards are in place, such as standard contractual clauses approved by the European Commission, to protect your data.</p>

      <h2 class="text-2xl mt-6">10. Cookies and Tracking Technologies</h2>
      <p>We use cookies and similar tracking technologies to enhance your user experience, analyze site traffic, and understand user preferences. You can manage cookie settings through your browser, and you have the right to opt-out of non-essential cookies.</p>
      <p>For more information, please refer to our [Cookie Policy] [link].</p>

      <h2 class="text-2xl mt-6">11. Changes to This Privacy Policy</h2>
      <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. Any updates will be posted on this page, and the "Effective Date" will be revised accordingly. We encourage you to review this policy regularly to stay informed about how we are protecting your personal data.</p>

      <h2 class="text-2xl mt-6">12. Contact Us</h2>
      <p>If you have any questions or concerns regarding this Privacy Policy or how we handle your personal data, please contact us at:</p>
      <p>Email: hello@brokerpayme.com</p>
</div>
@endsection