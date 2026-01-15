<?php
$pageTitle = "Report an Issue";
include "header.php"; 
?>

<div class="flex items-center justify-center min-h-screen bg-gray-100 px-4 py-12">
    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-2xl">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">SUBMIT YOUR ISSUE BELOW</h2>
        <p class="text-center text-gray-500 mb-8">Please provide details so we can assist you better.</p>
        
        <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Room Number</label>
                <input type="text" name="room_number" placeholder="Enter your Room Number (e.g., A101)" 
                       class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition shadow-sm" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">What is the issue?</label>
                <textarea name="issue_description" rows="4" placeholder="Shortly describe your issue (e.g., broken tap, electrical fault)" 
                          class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition shadow-sm" required></textarea>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border-2 border-dashed border-gray-300">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Upload an image (Optional)</label>
                <input type="file" name="image" 
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 cursor-pointer">
            </div>

            <button type="submit" class="w-full bg-[#6b8e6b] hover:bg-[#5a7a5a] text-white font-bold py-4 rounded-lg shadow-lg transform transition active:scale-95 text-lg">
                Submit Issue
            </button>
        </form>
    </div>
</div>

<?php // Add footer.php if available ?>;
 ?>
