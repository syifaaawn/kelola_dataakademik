    
    <style>
        .logout-button {
    background-color:rgb(59, 58, 58); /* Bootstrap red */
    border: none;
    padding: 10px 20px;
    color: white;
    cursor: pointer;
    border-radius: 8px;
    font-size: 16px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    font-weight: 500;
    }

    .logout-button:hover {
        background-color:rgb(59, 58, 58); /* Darker red */
        transform: scale(1.05);
    }

    </style>

    <!-- Sidebar Bootstrap -->
<div class="sidebar">
    <h4>Admin ASE</h4>
    <hr>
    <?php
    $role = $_SESSION['role'];

    // Ambil semua menu yang boleh diakses oleh role
    $akses = [];
    $queryAkses = mysqli_query($conn, "SELECT menu_id FROM rbac WHERE role_id = $role");
    while ($a = mysqli_fetch_assoc($queryAkses)) {
        $akses[] = $a['menu_id'];
    }

    // Ambil menu induk (parent_id IS NULL)
    $menuParent = mysqli_query($conn, "SELECT * FROM menu WHERE parent_id IS NULL");

    while ($parent = mysqli_fetch_assoc($menuParent)) {
        $parentId = $parent['id'];

        // Ambil menu anak berdasarkan parent_id
        $menuAnak = mysqli_query($conn, "SELECT * FROM menu WHERE parent_id = $parentId");
        $anakCount = mysqli_num_rows($menuAnak);

        // Cek apakah parent ada akses
        if (!in_array($parentId, $akses)) continue;

        if ($anakCount > 0) {
            // Parent dengan anak-anak
            echo '
            <a class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#menu_'.$parentId.'" role="button" aria-expanded="false" aria-controls="menu_'.$parentId.'">
                <span><i class="fas fa-folder"></i> '.$parent['namaMenu'].'</span>
                <i class="fas fa-caret-down"></i>
            </a>
            <div class="collapse ps-1" id="menu_'.$parentId.'">';

            while ($child = mysqli_fetch_assoc($menuAnak)) {
                if (in_array($child['id'], $akses)) {
                    echo '<a href="'.$child['url'].'"><i class="fas fa-angle-right"></i> '.$child['namaMenu'].'</a>';
                }
            }

            echo '</div>';
        } else {
            // Parent tanpa anak
            echo '<a href="'.$parent['url'].'"><i class="fas fa-user"></i> '.$parent['namaMenu'].'</a>';
        }
    }
    ?>
    <div class="logout mt-3">
        <a href="../auth/logout.php" class="logout-icon"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>
