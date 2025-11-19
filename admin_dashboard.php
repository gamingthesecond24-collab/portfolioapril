<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Database configuration
$host = 'sql100.infinityfree.com';
$dbname = 'if0_40440432_portfolio_db';
$username = 'if0_40440432'; // Change as needed
$password = 'C4KXZOETVj5'; // Change as needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get message statistics
    $stats_stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_messages,
            SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_messages,
            SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_messages,
            SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied_messages
        FROM contact_messages
    ");
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get messages with pagination
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;
    
    $messages_stmt = $pdo->prepare("
        SELECT * FROM contact_messages 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $messages_stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $messages_stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $messages_stmt->execute();
    $messages = $messages_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get total pages
    $total_stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages");
    $total_messages = $total_stmt->fetchColumn();
    $total_pages = ceil($total_messages / $limit);
    
    // Handle actions
    if (isset($_POST['action'])) {
        $message_id = $_POST['message_id'] ?? 0;
        
        switch ($_POST['action']) {
            case 'mark_read':
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
                $stmt->execute([$message_id]);
                break;
                
            case 'mark_replied':
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
                $stmt->execute([$message_id]);
                break;
                
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
                $stmt->execute([$message_id]);
                break;
        }
        
        header("Location: admin_dashboard.php?page=$page");
        exit;
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Portfolio Admin</h1>
                    <p class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600"><?php echo date('F j, Y'); ?></span>
                    <a href="admin_logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                <div class="text-sm text-gray-600 mb-1">Total Messages</div>
                <div class="text-3xl font-bold text-gray-900"><?php echo $stats['total_messages']; ?></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                <div class="text-sm text-gray-600 mb-1">New Messages</div>
                <div class="text-3xl font-bold text-green-600"><?php echo $stats['new_messages']; ?></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
                <div class="text-sm text-gray-600 mb-1">Read Messages</div>
                <div class="text-3xl font-bold text-yellow-600"><?php echo $stats['read_messages']; ?></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                <div class="text-sm text-gray-600 mb-1">Replied</div>
                <div class="text-3xl font-bold text-purple-600"><?php echo $stats['replied_messages']; ?></div>
            </div>
        </div>

        <!-- Messages Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Contact Messages</h2>
            </div>
            
            <?php if (empty($messages)): ?>
                <div class="p-8 text-center text-gray-500">
                    No messages found.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">From</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($messages as $message): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($message['name']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($message['email']); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-md truncate"><?php echo htmlspecialchars($message['message']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?php echo $message['status'] === 'new' ? 'bg-green-100 text-green-800' : 
                                                   ($message['status'] === 'read' ? 'bg-yellow-100 text-yellow-800' : 
                                                   'bg-purple-100 text-purple-800'); ?>">
                                            <?php echo ucfirst($message['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <?php if ($message['status'] === 'new'): ?>
                                                <form method="POST" class="inline">
                                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                    <input type="hidden" name="action" value="mark_read">
                                                    <button type="submit" class="text-blue-600 hover:text-blue-900">Mark Read</button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                <input type="hidden" name="action" value="mark_replied">
                                                <button type="submit" class="text-purple-600 hover:text-purple-900">Mark Replied</button>
                                            </form>
                                            
                                            <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-700">
                            Showing <?php echo count($messages); ?> of <?php echo $total_messages; ?> messages
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>" class="px-3 py-1 border border-gray-300 rounded text-sm <?php echo $i == $page ? 'bg-blue-500 text-white' : 'hover:bg-gray-50'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>