  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto-dismiss alerts after 4 seconds
    document.querySelectorAll('.close-btn').forEach(btn => {
      btn.addEventListener('click', () => btn.closest('.app-alert').remove());
    });
    setTimeout(() => {
      document.querySelectorAll('.app-alert').forEach(el => el.remove());
    }, 4000);
  </script>
</body>
</html>
