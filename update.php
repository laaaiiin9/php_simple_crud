<?php
include 'components/pdo.php';

if (isset($_GET['userid'])) {
    $userDataQuery = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $userDataQuery->execute([$_GET['userid']]);
    $user = $userDataQuery->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return http_response_code(404);
        exit('User not found');
    }

    $message = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $inputName = $_POST['firstname'] ?? '';
        $inputLast = $_POST['lastname'] ?? '';

        if ($inputName == '' || $inputLast == '') {
            $message = "Please check all fields.";
            header("Location: update.php?userid={$user['id']}&success=0&message={$message}");
        } else {
            try {
                $sql = "UPDATE users SET firstname = ?, lastname = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);

                $newFirstname = $inputName;
                $newLastname  = $inputLast; // change this to the id you want to update

                $stmt->execute([$newFirstname, $newLastname, $user['id']]);
                $message = "User updated successfully!";
                header("Location: update.php?userid={$user['id']}&success=1&message={$message}");
            } catch (PDOException $error) {
                echo 'Error on updating user: ' . $error->getMessage();
            }
        }
    }
} else {
    return http_response_code(404);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h4 mb-4 text-center">Update User (<?= htmlspecialchars($user['firstname']); ?>)</h1>
                        <form method="post" class="needs-validation" novalidate>
                            <?php if (isset($_GET['success']) && $_GET["success"] == 1): ?>
                                <div class="alert alert-success"><?= $_GET['message'] ?></div>
                            <?php endif; ?>
                            <?php if (isset($_GET['success']) && $_GET["success"] == 0): ?>
                                <div class="alert alert-danger"><?= $_GET['message'] ?></div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name</label>
                                <input type="text" id="firstname" name="firstname" class="form-control" value="<?= htmlspecialchars($user['firstname']); ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="lastname" class="form-label">Last Name</label>
                                <input type="text" id="lastname" name="lastname" class="form-control" value="<?= htmlspecialchars($user['lastname']); ?>" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Save User</button>
                                <button type="button" class="btn btn-secondary btn-lg mt-2" onclick="window.location.href='view.php'">View Users</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        
    </script>
</body>

</html>