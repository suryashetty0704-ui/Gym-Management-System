 /* SELECT ALL */
        document.getElementById('selectAll').onclick = function() {
            document.querySelectorAll('input[name="member_ids[]"]').forEach(cb => {
                cb.checked = this.checked;
            });
        };

        /* VALIDATION */
        document.querySelector("form").onsubmit = function() {

            let trainer = document.getElementById("trainerSelect").value;
            let checked = document.querySelectorAll('input[name="member_ids[]"]:checked');

            if (!trainer) {
                alert("Select trainer first");
                return false;
            }

            if (checked.length === 0) {
                alert("Select at least one member");
                return false;
            }

            return true;
        };