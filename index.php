<?php
require_once 'config.php';

$message = '';
$messageType = 'success';

function cleanInput($value)
{
    return trim(htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = cleanInput($_POST['name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $course = cleanInput($_POST['course'] ?? '');
    $phone = cleanInput($_POST['phone'] ?? '');
    $enrollmentDate = cleanInput($_POST['enrollment_date'] ?? '');
    $status = cleanInput($_POST['status'] ?? 'Active');

    try {
        if ($action === 'create') {
            $statement = $pdo->prepare(
                'INSERT INTO students (name, email, course, phone, enrollment_date, status)
                 VALUES (:name, :email, :course, :phone, :enrollment_date, :status)'
            );
            $statement->execute([
                ':name' => $name,
                ':email' => $email,
                ':course' => $course,
                ':phone' => $phone,
                ':enrollment_date' => $enrollmentDate,
                ':status' => $status,
            ]);
            $message = 'Student added successfully.';
        }

        if ($action === 'update') {
            $id = (int) ($_POST['id'] ?? 0);
            $statement = $pdo->prepare(
                'UPDATE students
                 SET name = :name, email = :email, course = :course, phone = :phone,
                     enrollment_date = :enrollment_date, status = :status
                 WHERE id = :id'
            );
            $statement->execute([
                ':name' => $name,
                ':email' => $email,
                ':course' => $course,
                ':phone' => $phone,
                ':enrollment_date' => $enrollmentDate,
                ':status' => $status,
                ':id' => $id,
            ]);
            $message = 'Student updated successfully.';
        }
    } catch (PDOException $error) {
        $message = str_contains($error->getMessage(), 'Duplicate')
            ? 'A student with this email already exists.'
            : 'Unable to save student details.';
        $messageType = 'danger';
    }
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $statement = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $statement->execute([':id' => $id]);
    $message = 'Student deleted successfully.';
}

$editStudent = null;
if (isset($_GET['edit'])) {
    $statement = $pdo->prepare('SELECT * FROM students WHERE id = :id');
    $statement->execute([':id' => (int) $_GET['edit']]);
    $editStudent = $statement->fetch();
}

$students = $pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();
$activeCount = count(array_filter($students, fn($student) => $student['status'] === 'Active'));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark">
        <div class="container">
            <span class="navbar-brand fw-semibold">Student Management System</span>
        </div>
    </nav>

    <main class="container py-4">
        <section class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="summary-box">
                    <span>Total Students</span>
                    <strong><?php echo count($students); ?></strong>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-box">
                    <span>Active Students</span>
                    <strong><?php echo $activeCount; ?></strong>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-box">
                    <span>Courses Listed</span>
                    <strong><?php echo count(array_unique(array_column($students, 'course'))); ?></strong>
                </div>
            </div>
        </section>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h1 class="h5 mb-0"><?php echo $editStudent ? 'Edit Student' : 'Add Student'; ?></h1>
                    </div>
                    <div class="card-body">
                        <form method="post" id="studentForm" novalidate>
                            <input type="hidden" name="action" value="<?php echo $editStudent ? 'update' : 'create'; ?>">
                            <?php if ($editStudent): ?>
                                <input type="hidden" name="id" value="<?php echo $editStudent['id']; ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label" for="name">Student Name</label>
                                <input class="form-control" id="name" name="name" required
                                       value="<?php echo $editStudent['name'] ?? ''; ?>">
                                <div class="invalid-feedback">Please enter the student name.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input class="form-control" type="email" id="email" name="email" required
                                       value="<?php echo $editStudent['email'] ?? ''; ?>">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="course">Course</label>
                                <select class="form-select" id="course" name="course" required>
                                    <option value="">Select course</option>
                                    <?php foreach (['BCA', 'BSc IT', 'MCA', 'Diploma IT', 'B.Tech', 'M.Tech'] as $course): ?>
                                        <option value="<?php echo $course; ?>" <?php echo (($editStudent['course'] ?? '') === $course) ? 'selected' : ''; ?>>
                                            <?php echo $course; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select a course.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="phone">Phone</label>
                                <input class="form-control" id="phone" name="phone" pattern="[0-9]{10}" required
                                       value="<?php echo $editStudent['phone'] ?? ''; ?>">
                                <div class="invalid-feedback">Please enter a 10 digit phone number.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="enrollment_date">Enrollment Date</label>
                                <input class="form-control" type="date" id="enrollment_date" name="enrollment_date" required
                                       value="<?php echo $editStudent['enrollment_date'] ?? ''; ?>">
                                <div class="invalid-feedback">Please select the enrollment date.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Active" <?php echo (($editStudent['status'] ?? '') === 'Active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo (($editStudent['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button class="btn btn-primary" type="submit">
                                    <?php echo $editStudent ? 'Update Student' : 'Add Student'; ?>
                                </button>
                                <?php if ($editStudent): ?>
                                    <a class="btn btn-outline-secondary" href="index.php">Cancel Edit</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <h2 class="h5 mb-0">Student Records</h2>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" id="courseFilter">
                                    <option value="">All Courses</option>
                                    <?php foreach (array_unique(array_column($students, 'course')) as $course): ?>
                                        <option value="<?php echo $course; ?>"><?php echo $course; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control" id="searchInput" placeholder="Search students">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="studentTable">
                                <?php foreach ($students as $student): ?>
                                    <tr data-course="<?php echo $student['course']; ?>">
                                        <td><?php echo $student['name']; ?></td>
                                        <td><?php echo $student['email']; ?></td>
                                        <td><?php echo $student['course']; ?></td>
                                        <td><?php echo $student['phone']; ?></td>
                                        <td>
                                            <span class="badge text-bg-<?php echo $student['status'] === 'Active' ? 'success' : 'secondary'; ?>">
                                                <?php echo $student['status']; ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-primary" href="index.php?edit=<?php echo $student['id']; ?>">Edit</a>
                                            <a class="btn btn-sm btn-outline-danger delete-link" href="index.php?delete=<?php echo $student['id']; ?>">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white text-muted">
                        <span id="visibleCount"><?php echo count($students); ?></span> record(s) visible
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
