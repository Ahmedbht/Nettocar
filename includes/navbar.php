<div class="navbar">
    <div class="navbar-left">
        <button class="hamburger" onclick="toggleSidebar()">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <img src="assets/logo.png" alt="NETTOCAR">
        <span>NETTOCAR</span>
    </div>
    <div class="navbar-right">
        <span>Bienvenue, <?php echo $_SESSION['user']['username']; ?></span>
        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>
</div>

<!-- Overlay -->
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- Photo Modal -->
<div class="photo-modal" id="photoModal" onclick="closeModal()">
    <img id="modalImg" src="" alt="Photo">
</div>

<script>
function toggleSidebar() {
    var sidebar = document.querySelector('.sidebar');
    var overlay = document.getElementById('overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
}

function openPhoto(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('photoModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('photoModal').style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeModal();
});
</script>