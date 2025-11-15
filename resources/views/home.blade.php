<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube Downloader</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 h-screen flex justify-center items-center">

    <div class="bg-white w-96 p-8 rounded-2xl shadow-xl">
        
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
            YouTube Video Downloader
        </h2>

        <form action="/download" method="POST">
            @csrf
            <input 
                type="text" 
                name="url" 
                required
                placeholder="Paste YouTube URL here..."
                class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-400 outline-none mb-5"
            >

            <button 
                type="submit"
                class="w-full bg-red-500 hover:bg-red-600 transition text-white font-semibold p-3 rounded-xl"
            >
                Download
            </button>
        </form>

        <p class="text-center text-gray-500 text-sm mt-4">
            Fast • Free • No login required
        </p>

    </div>

</body>
</html>
