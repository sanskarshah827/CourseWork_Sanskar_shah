// Simple AJAX features

// 1. Search Autocomplete
function setupAutocomplete() {
  const searchInput = document.getElementById("searchInput");
  if (!searchInput) return;

  searchInput.addEventListener("input", function () {
    const query = this.value.trim();
    if (query.length < 2) return;

    fetch(`api/search.php?q=${encodeURIComponent(query)}`)
      .then((response) => response.json())
      .then((data) => {
        showSuggestions(data);
      });
  });
}

// 2. Load More Posts
let page = 1;
function loadMorePosts() {
  page++;
  document.getElementById("loadMoreBtn").style.display = "none";
  document.getElementById("loading").style.display = "block";

  fetch(`api/load_posts.php?page=${page}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.posts.length > 0) {
        addPostsToPage(data.posts);
        if (data.hasMore) {
          document.getElementById("loadMoreBtn").style.display = "block";
        }
      }
      document.getElementById("loading").style.display = "none";
    });
}

// 3. Live Form Validation
function validateForm(formId) {
  const form = document.getElementById(formId);
  const inputs = form.querySelectorAll("input[required], textarea[required]");

  for (let input of inputs) {
    if (!input.value.trim()) {
      alert(`Please fill in ${input.name}`);
      input.focus();
      return false;
    }
  }
  return true;
}
