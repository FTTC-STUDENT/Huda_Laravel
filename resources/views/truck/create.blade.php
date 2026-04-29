<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Truck</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
        
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            🚚 Add New Truck
        </h2>

        <form method="POST" action="/truck/store" class="space-y-5">
            @csrf

            <!-- Truck Name -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">
                    Truck Name
                </label>
                <input 
                    type="text" 
                    name="name"
                    placeholder="Enter truck name"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Truck Number -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">
                    Truck Number
                </label>
                <input 
                    type="text" 
                    name="number"
                    placeholder="Enter truck number"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Button -->
            <button 
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-200"
            >
                Save Truck
            </button>
        </form>

    </div>

</body>
</html>