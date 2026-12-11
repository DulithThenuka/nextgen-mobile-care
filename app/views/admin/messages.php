<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<div class="messages-card">
    <div class="messages-header">
        <h2>Customer Messages</h2>
        <p>Read messages sent from the contact form in one clean table.</p>
    </div>

    <div class="table-wrap">
        <table class="messages-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($messages)): ?>
                    <?php foreach($messages as $message): ?>
                        <tr>
                            <td><?php echo $message->id; ?></td>
                            <td><?php echo htmlspecialchars($message->name); ?></td>
                            <td><?php echo htmlspecialchars($message->email); ?></td>
                            <td><?php echo htmlspecialchars($message->subject); ?></td>
                            <td class="message-text"><?php echo nl2br(htmlspecialchars($message->message)); ?></td>
                            <td><?php echo htmlspecialchars($message->created_at); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-row">No messages found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>