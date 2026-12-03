    </main>
    <?php if (($layout ?? 'app') === 'app'): ?>
        </div>
        <footer class="app-footer">
            <span>FuelPro &copy; <?= date('Y') ?></span>
            <span>PHP MVC &middot; PostgreSQL &middot; Bootstrap</span>
        </footer>

        <!-- Bootstrap confirmation modal, used by every form that has data-confirm -->
        <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmModalTitle"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Please confirm</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="confirmModalMessage">Are you sure you want to continue?</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmModalYes"><i class="bi bi-trash3 me-2"></i>Yes, delete</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (($layout ?? 'app') === 'app'): ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<?php endif; ?>
<script src="assets/js/script.js"></script>
</body>
</html>
