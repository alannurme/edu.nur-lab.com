<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('student/includes/head', array('page_title' => 'Library Books', 'institution' => $institution)); ?>
    <style>
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .custom-table th {
            background: #f8fafc;
            padding: 12px 16px;
            font-weight: 700;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .custom-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
        }
    </style>
</head>
<body>

    <?php $this->load->view('student/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('student/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">Library &amp; Borrowed Books</h2>
                <p style="font-size: 13px; color: #64748b;">Keep track of borrowed library books, due dates, and return status.</p>
            </div>

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Book Title</th>
                                <th>Author / Publisher</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Fine</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($issued_books)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                        <i class="fa-solid fa-book-bookmark" style="font-size: 36px; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                                        You have not borrowed any books from the library yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($issued_books as $b): ?>
                                    <?php
                                        $is_returned = (!empty($b->return_date) || strtolower($b->status ?? '') === 'returned');
                                        $is_overdue = (!$is_returned && !empty($b->due_date) && strtotime($b->due_date) < time());
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td>
                                            <strong style="color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars($b->book_title ?: 'Untitled Book'); ?></strong>
                                            <?php if (!empty($b->book_number)): ?>
                                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                                    Book No: <span style="font-family: monospace; font-weight: 600; color: #2563eb;"><?php echo htmlspecialchars((string)($b->book_number ?? '')); ?></span>
                                                    <?php if (!empty($b->rack_number)): ?> | Rack: <?php echo htmlspecialchars((string)($b->rack_number ?? '')); ?><?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="color: #475569;">
                                            <?php echo htmlspecialchars($b->author_name ?? 'Unknown'); ?>
                                            <?php if (!empty($b->publisher_name)): ?>
                                                <div style="font-size: 11px; color: #94a3b8;"><?php echo htmlspecialchars((string)($b->publisher_name ?? '')); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo !empty($b->issue_date) ? date('d M, Y', strtotime($b->issue_date)) : '-'; ?></td>
                                        <td>
                                            <span style="font-weight: 700; color: <?php echo $is_overdue ? '#dc2626' : '#0f172a'; ?>;">
                                                <?php echo !empty($b->due_date) ? date('d M, Y', strtotime($b->due_date)) : '-'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo !empty($b->return_date) ? date('d M, Y', strtotime($b->return_date)) : '-'; ?>
                                        </td>
                                        <td>
                                            <?php if ($is_returned): ?>
                                                <span style="background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">
                                                    <i class="fa-solid fa-check"></i> Returned
                                                </span>
                                            <?php elseif ($is_overdue): ?>
                                                <span style="background: #fee2e2; color: #dc2626; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> Overdue
                                                </span>
                                            <?php else: ?>
                                                <span style="background: #eff6ff; color: #2563eb; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">
                                                    <i class="fa-solid fa-book-open"></i> Issued
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($b->fine_amount) && floatval($b->fine_amount) > 0): ?>
                                                <span style="color: #dc2626; font-weight: 700;">৳<?php echo number_format(floatval($b->fine_amount ?? 0), 2); ?></span>
                                            <?php else: ?>
                                                <span style="color: #64748b;">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
