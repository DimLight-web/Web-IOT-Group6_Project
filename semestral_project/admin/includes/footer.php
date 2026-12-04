    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById("adminSidebar");
        const menuBtn = document.querySelector(".menu-toggle");

        menuBtn.addEventListener("click", () => {
            sidebar.classList.toggle("show");
        });

        // If the user click outside the sidebar will close
        document.addEventListener("click", (e) => {
            if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                sidebar.classList.remove("show");
            }
        });

        // Makes text safe to put inside HTML (so names with < > cannot break the page)
        function escapeHtml(text) {
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
        }

        // Search box for the tables
        function filterTable(input, tableId) {
            const filter = input.value.toLowerCase();
            const table = document.getElementById(tableId);
            const tbody = table.querySelector("tbody");
            const rows = tbody.querySelectorAll("tr");

            let found = false;

            rows.forEach(row => {

                // Skip the "No Users Record Found" row
                if (row.cells.length < 5) {
                    return
                };

                const fullName = row.cells[1].textContent.toLowerCase();
                const contact = row.cells[2].textContent.toLowerCase();
                const email = row.cells[3].textContent.toLowerCase();

                if (fullName.includes(filter) || contact.includes(filter) ||email.includes(filter)) {
                    row.style.display = "";
                    found = true;

                } else {
                    row.style.display = "none";

                }
            });

                // Remove old no-result row
                const existingNoResult = document.getElementById("noResultRow");
                if (existingNoResult) {
                    existingNoResult.remove();
                }

                // Add no-result row if nothing found
                if (!found) {
                    tbody.insertAdjacentHTML("beforeend", `
                        <tr id="noResultRow">
                        <td colspan="5" class="text-center text-muted">
                            No matching customers found.
                        </td>
                    </tr>
                `);
            }
        }
        
     
    </script>
</body>
</html>
