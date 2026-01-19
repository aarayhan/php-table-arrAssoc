<?php
$conn = mysqli_connect('localhost', 'root', '', 'books');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$result = mysqli_query($conn, "SELECT * FROM detail");
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Top 10 Recommendations Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4">
        
        <h1 class="text-4xl font-bold text-center mb-8 text-gray-800">My Top 10 Recommendations Books</h1>
        
        
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">No.</th>
                        <th class="px-6 py-4 text-left font-semibold">Judul</th>
                        <th class="px-6 py-4 text-left font-semibold">Penerbit</th>
                        <th class="px-6 py-4 text-left font-semibold">Penulis</th>
                        <th class="px-6 py-4 text-left font-semibold">Tahun Penerbit</th>
                        <th class="px-6 py-4 text-left font-semibold">Jumlah Halaman</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php 
                    $no = 1;
                    while($detail = mysqli_fetch_assoc($result)) : 
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-blue-600 w-16"><?php echo $no; ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900 break-words max-w-xs"><?php echo $detail['judul']; ?></td>
                        <td class="px-6 py-4 text-gray-700 break-words"><?php echo $detail['penerbit']; ?></td>
                        <td class="px-6 py-4 text-gray-700 break-words"><?php echo $detail['penulis']; ?></td>
                        <td class="px-6 py-4 text-gray-700 w-24 text-center"><?php echo $detail['tahun_penerbit']; ?></td>
                        <td class="px-6 py-4 text-gray-700 w-24 text-center"><?php echo $detail['jumlah_halaman']; ?></td>
                    </tr>
                    <?php 
                    $no++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-gray-600">© <?php echo date('Y'); ?> My Book Recommendations</p>
        </div>
    </div>
</body>
</html>