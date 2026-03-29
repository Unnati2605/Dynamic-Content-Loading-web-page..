document.addEventListener("DOMContentLoaded", async () => {
    // 1. Check Authentication Status on Load
    try {
        const authRes = await fetch('check_auth.php');
        if (!authRes.ok) {
            window.location.href = 'auth.html';
            return;
        }
        const authData = await authRes.json();
        const nameElement = document.getElementById("user-name-display");
        if(nameElement && authData.status === 'logged_in') {
            nameElement.innerText = authData.full_name;
        }
    } catch (e) {
        window.location.href = 'auth.html';
        return;
    }

    const navButtons = document.querySelectorAll(".nav-btn");
    const contentDiv = document.getElementById("content");
    const loadingSpinner = document.getElementById("loading");
    
    const menuToggle = document.getElementById("menu-toggle");
    const sidebar = document.getElementById("sidebar");
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener("click", () => sidebar.classList.toggle("active"));
        document.addEventListener("click", (e) => {
            if (window.innerWidth <= 900 && !sidebar.contains(e.target) && e.target !== menuToggle) {
                sidebar.classList.remove("active");
            }
        });
    }

    // Dynamic Navigation & Fetch
    const loadContent = async (section) => {
        if (loadingSpinner) {
            loadingSpinner.classList.remove("hidden");
            loadingSpinner.style.display = "flex";
        }
        
        contentDiv.style.opacity = '0';
        contentDiv.style.transition = 'opacity 0.3s ease';

        try {
            const response = await fetch(`${section}.php`);
            
            // Redirect if session expired
            if (response.status === 401) {
                window.location.href = 'auth.html';
                return;
            }
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const htmlContent = await response.text();
            
            setTimeout(() => {
                contentDiv.innerHTML = htmlContent;
                
                if (loadingSpinner) {
                    loadingSpinner.classList.add("hidden");
                    setTimeout(() => { loadingSpinner.style.display = "none"; }, 300);
                }

                contentDiv.style.opacity = '1';
                contentDiv.classList.remove('content-area');
                void contentDiv.offsetWidth; 
                contentDiv.classList.add('content-area');

                // Attach handlers to newly fetched forms
                attachDynamicForms(section);
                
            }, 300);
            
        } catch (error) {
            console.error("Error fetching content:", error);
            contentDiv.innerHTML = `
                <div class="card" style="border-left: 4px solid #ef4444;">
                    <h2 style="color: #ef4444;">Network Error</h2>
                    <p>Failed to connect to the server securely.</p>
                </div>
            `;
            contentDiv.style.opacity = '1';
            
            if (loadingSpinner) {
                loadingSpinner.classList.add("hidden");
                loadingSpinner.style.display = "none";
            }
        }
    };

    // Form Submission Interception (AJAX Post)
    const attachDynamicForms = (currentSection) => {
      const forms = document.querySelectorAll(".dynamic-form");
      forms.forEach((form) => {
        form.addEventListener("submit", async (e) => {
          e.preventDefault();
          const btn = form.querySelector("button");
          btn.innerText = "Saving...";
          btn.disabled = true;

          const formData = new FormData(form);
          formData.append("type", form.getAttribute("data-type"));

          try {
            const res = await fetch("add_item.php", {
              method: "POST",
              body: formData,
            });
            if (res.status === 401) {
              window.location.href = "auth.html";
              return;
            }

            // Soft reload current section to see the new item
            loadContent(currentSection);
          } catch (err) {
            console.error("Save error");
            btn.innerText = "Error Saving";
          }
        });
      });

      // Attach delete buttons
      const deleteBtns = document.querySelectorAll(".delete-btn");
      deleteBtns.forEach((btn) => {
        btn.addEventListener("click", async (e) => {
          if (!confirm("Are you sure you want to delete this?")) return;
          const id = btn.getAttribute("data-id");
          const type = btn.getAttribute("data-type");

          btn.innerHTML = "...";
          btn.disabled = true;

          const formData = new FormData();
          formData.append("id", id);
          formData.append("type", type);

          try {
            const res = await fetch("delete_item.php", {
              method: "POST",
              body: formData,
            });
            if (res.status === 401) {
              window.location.href = "auth.html";
              return;
            }
            loadContent(currentSection);
          } catch (err) {
            console.error("Delete error");
            btn.innerHTML = "&times;";
            btn.disabled = false;
          }
        });
      });
    };;

    navButtons.forEach(button => {
        button.addEventListener("click", (e) => {
            // Check if it's the logout button, don't prevent default
            if(button.getAttribute("href") === "logout.php") return;

            e.preventDefault(); 
            navButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");
            
            const section = button.getAttribute("data-section");
            if(section) {
                loadContent(section);
            }

            if (window.innerWidth <= 900 && sidebar) {
                sidebar.classList.remove("active");
            }
        });
    });

    loadContent("home");
});
