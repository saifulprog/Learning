<!DOCTYPE html>
<html>
<head>
    <title>স্বাগতম</title>
</head>
<body>
    <h2>প্রিয় {{ $user->name }},</h2>
    <p>আমাদের সিস্টেমে আপনার রেজিস্ট্রেশন সফলভাবে সম্পন্ন হয়েছে।</p>
    <p>আপনার লগইন ডিটেইলস নিচে দেওয়া হলো:</p>
    <ul>
        <li><strong>ইমেইল (User ID):</strong> {{ $user->email }}</li>
        <li><strong>পাসওয়ার্ড:</strong> {{ $password }}</li>
    </ul>
    <p>নিরাপত্তার স্বার্থে লগইন করার পর পাসওয়ার্ড পরিবর্তন করে নিন।</p>
</body>
</html>