(function ($) {
    "use strict";

    $(document).ready(function () {
        let currentPage      = NewsInfo.current_page || 1;
        let currentCategory  = '';
        let currentPostType  = NewsInfo.default_postype || 'post';
        let totalPosts       = 0;
        let filterCategories = NewsInfo.filter_categories || [];

        function getQueryParams() {
            let params = new URLSearchParams(window.location.search);
            return {
                page:     params.get('page')     || 1,
                category: params.get('category') || '',
                postype:  params.get('postype')  || currentPostType,
            };
        }

        function updateUrl(page, categoryId, postType) {
            let url = `${location.pathname}?page=${page}`;
            if (categoryId) url += `&category=${categoryId}`;
            if (postType)   url += `&postype=${postType}`;
            history.pushState({ page, category: categoryId, postype: postType }, '', url);
        }

        function fadeOutGrid(callback) {
            $('#main-posts').animate({ opacity: 0 }, 200, function () {
                callback();
            });
        }

        function fadeInGrid() {
            $('#main-posts').animate({ opacity: 1 }, 300);
        }

        function buildPostCard(post) {

            let imageHtml = '';
            if (post.featured_image_src) {
                imageHtml = `
                    <div class="post-image relative overflow-visible">
                        <a class="block w-full h-full relative z-[2]"
                           href="${post.permalink}"
                           tabindex="0"
                           aria-label="${post.title}"
                           title="${post.title}">
                            <img src="${post.featured_image_src}"
                                 alt="${post.title}"
                                 class="w-full h-full transition-all duration-500">
                        </a>
                    </div>`;
            }

            let categoryHtml = '';
            if (post.categories && post.categories.length > 0) {
                const filtered = post.categories.filter(c => c.toLowerCase() !== 'all');
                if (filtered.length > 0) {
                    categoryHtml = `
                        <div class="eyebrow cat-post">
                            ${filtered.join(', ')}
                        </div>`;
                }
            }

            let descHtml = '';
            if (post.short_description) {
                descHtml = `
                    <div class="post-description mt-[20px]">
                        ${post.short_description}
                    </div>`;
            }

            return `
                <div class="post-card">
                    ${imageHtml}
                    <div class="post-content group">
                        ${categoryHtml}
                        <h3 class="post-title mt-[20px] mb-0">
                            <a class="group-hover:text-secondary"
                               href="${post.permalink}"
                               tabindex="0"
                               aria-label="${post.title}"
                               title="${post.title}">
                                ${post.title}
                            </a>
                        </h3>
                        ${descHtml}
                    </div>
                </div>`;
        }

        function fetchPosts(page, categoryId, postType, isFilter) {
            categoryId = categoryId || '';
            postType   = postType   || currentPostType;
            isFilter   = isFilter   || false;

            updateUrl(page, categoryId, postType);

            let queryArgs = `?page=${page}&per_page=${NewsInfo.posts_per_page}`;
            if (categoryId) queryArgs += `&category=${categoryId}`;
            if (postType)   queryArgs += `&postype=${postType}`;

            // Always pass the allowed category pool
            if (filterCategories.length > 0) {
                queryArgs += `&filter_categories=${filterCategories.join(',')}`;
            }

            function doFetch() {
                $.ajax({
                    url: `${NewsInfo.rest_url}ro-posts-block/v1/get-posts/${queryArgs}`,
                    method: 'GET',
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader('X-WP-Nonce', NewsInfo.nonce);
                    },
                    success: function (response, status, xhr) {
                        totalPosts = parseInt(xhr.getResponseHeader('X-WP-Total'));

                        if (page === 1) {
                            $('#main-posts').html('');
                        }

                        if (response.length === 0 && page === 1) {
                            $('#main-posts').html(
                                '<div class="col-span-3 text-center text-primary mt-6 py-12"><p class="text-[20px] font-bold">It looks like nothing was found.</p></div>'
                            );
                            $('#load-more').hide();
                            fadeInGrid();
                            return;
                        }

                        response.forEach(function (post) {
                            $('#main-posts').append(buildPostCard(post));
                        });

                        const loaded = $('#main-posts .post-card').length;
                        loaded >= totalPosts ? $('#load-more').hide() : $('#load-more').show();

                        fadeInGrid();
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching posts:', error);
                        fadeInGrid();
                    },
                });
            }

            // Fade out first when switching categories, then fetch
            if (isFilter) {
                fadeOutGrid(doFetch);
            } else {
                doFetch();
            }
        }

        // Mobile dropdown toggle
        $('.posts-dropdown-button').on('click', function (e) {
            e.preventDefault();
            $('.posts-dropdown-menu').toggleClass('hidden');
            $('.posts-dropdown-icon').toggleClass('rotate-180');
        });

        // Close on outside click
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.posts-dropdown-wrapper').length) {
                $('.posts-dropdown-menu').addClass('hidden');
                $('.posts-dropdown-icon').removeClass('rotate-180');
            }
        });

        // Category filter clicks
        $(document).on('click', '.select-category-blog .blog-link', function (e) {
            e.preventDefault();

            const categoryId   = $(this).data('category-id') || '';
            const postType     = $(this).data('postype');
            const categoryName = $(this).text().trim();

            currentCategory = categoryId;
            currentPostType = postType;
            currentPage     = 1;

            // Pass isFilter=true to trigger fade out/in
            fetchPosts(currentPage, currentCategory, currentPostType, true);

            // Active states
            $('.select-category-blog .blog-link').removeClass('active');
            $(`.select-category-blog .blog-link[data-category-id="${categoryId}"]`).addClass('active');

            // Mobile label
            $('.posts-dropdown-selected').text(categoryName);
            $('.posts-dropdown-menu').addClass('hidden');
            $('.posts-dropdown-icon').removeClass('rotate-180');
        });

        // Browser back/forward
        window.onpopstate = function (event) {
            if (event.state) {
                currentPage     = event.state.page;
                currentCategory = event.state.category;
                currentPostType = event.state.postype;
            } else {
                let p           = getQueryParams();
                currentPage     = parseInt(p.page);
                currentCategory = p.category;
                currentPostType = p.postype;
            }
            fetchPosts(currentPage, currentCategory, currentPostType, true);
        };

        // Load more — no fade, just append
        $('#load-more').on('click', function (e) {
            e.preventDefault();
            currentPage++;
            fetchPosts(currentPage, currentCategory, currentPostType, false);
        });

        // Init
        function loadInitialPosts() {
            let params      = getQueryParams();
            currentPage     = parseInt(params.page);
            currentCategory = params.category;
            currentPostType = params.postype;

            if (currentCategory) {
                $('.select-category-blog .blog-link').removeClass('active');
                $(`.select-category-blog .blog-link[data-category-id="${currentCategory}"]`).addClass('active');
                const catName = $(`.select-category-blog .blog-link[data-category-id="${currentCategory}"]`).first().text().trim();
                if (catName) $('.posts-dropdown-selected').text(catName);
            }
        }

        loadInitialPosts();
    });

})(jQuery);