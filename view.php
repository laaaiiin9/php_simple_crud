<?php
include "components/pdo.php";

$sql = "SELECT * FROM users";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 mb-0">Users</h1>
      <div class="d-flex justify-content-end gap-2">
        <a href="add.php" class="btn btn-primary">Add User</a>
        <button id="btnDeleteAll" class="btn btn-danger">Delete All</button>
      </div>

    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <?php if (count($users) > 0): ?>
          <div class="alert alert-success visually-hidden" id="alertMsg"></div>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">First Name</th>
                  <th scope="col">Last Name</th>
                  <th scope="col">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($users as $user): ?>
                  <tr id="row-<?= htmlspecialchars($user['id']); ?>">
                    <td><?php echo htmlspecialchars((string) $user["id"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($user["firstname"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($user["lastname"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td>
                      <a class="btn btn-success btn-sm" href="/update.php?userid=<?= htmlspecialchars($user['id']); ?>">Edit</a>
                      <a class="btn btn-danger btn-sm btn-delete" data-id="<?= htmlspecialchars($user['id']); ?>">Delete</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No users found. Add your first user.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Confirm Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete?
          </div>
          <div class="modal-footer">
            <form method="POST" action="delete.php" id="deleteForm">
              <input type="hidden" name="userid" id="deleteUserId">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="deleteAllModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Confirm Truncate?</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete all data from users table?
          </div>
          <div class="modal-footer">
            <form method="POST" action="deleteall.php" id="deleteAllForm">
              <!--<input type="hidden" name="userid" id="deleteUserId">-->
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </form>
          </div>
        </div>
      </div>
    </div>


  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const deleteUserId = document.getElementById('deleteUserId');
    const alertMsg = document.getElementById('alertMsg');

    const deleteForm = document.getElementById('deleteForm');

    const deleteAllBtn = document.getElementById('btnDeleteAll');
    const deleteAllForm = document.getElementById('deleteAllForm');
    const deleteAllModal = new bootstrap.Modal(document.getElementById('deleteAllModal'));

    function showAlert(msg) {
      alertMsg.classList.remove('visually-hidden');
      alertMsg.style.opacity = 1;
      alertMsg.style.transition = 'opacity 0.5s ease';
      alertMsg.textContent = msg;

      setTimeout(function() {
        alertMsg.style.opacity = 0.1;
        setTimeout(function() {
          alertMsg.classList.add('visually-hidden');
        }, 500);
      }, 2500);
    }

    deleteForm.addEventListener('submit', async function(e) {
      e.preventDefault();

      const formData = new FormData(deleteForm);

      try {
        const response = await fetch('delete.php', {
          method: 'POST',
          body: formData
        });

        const result = await response.json();

        if (result.status === 'success') {
          const row = document.getElementById('row-' + result.id);
          if (row) {
            row.remove();
          }

          deleteModal.hide();

          showAlert(result.message);
        } else {
          alert(result.message);
        }

      } catch (error) {
        alert("Error: " + error);
      }

    });

    deleteAllForm.addEventListener('submit', async function(e) {
      e.preventDefault();

      const formAllData = new FormData(deleteAllForm);

      try {
        const response = await fetch('deleteall.php', {
          method: 'POST',
          body: formAllData
        });

        const result = await response.json();

        if (result.status === 'success') {
          document.querySelectorAll('tbody tr').forEach(row => row.remove());
          deleteAllModal.hide();
          showAlert(result.message);
        } else {
          showAlert(result.message);
        }

      } catch(error) {
        showAlert(error);
      }


    });

    deleteAllBtn.addEventListener('click', function() {
      deleteAllModal.show();
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', function() {
        console.log('Delete clicked!');

        const userId = this.getAttribute('data-id');
        deleteUserId.value = userId;

        deleteModal.show();
      });
    });
  </script>

</body>

</html