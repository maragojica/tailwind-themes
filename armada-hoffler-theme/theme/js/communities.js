(function($) {
    "use strict";
    $(document).ready(function ($) {
        let currentPage = communitiesInfo.current_page || 1;
        let currentState = '';
        let totalPosts = 0;

        function getQueryParams() {
            let params = new URLSearchParams(window.location.search);
            return {
                page: params.get('page') || 1,
                state: params.get('category') || ''
            };
        }

        function updateUrl(page, state = '') {
            let stateObj = { page, category: state };
            let url = `${location.pathname}?page=${page}`;
            if (state) url += `&category=${state}`;
            history.pushState(stateObj, '', url);
        }

        function fetchPosts(page = currentPage, state = '') {
            updateUrl(page, state);
            let queryArgs = `?page=${page}&per_page=${communitiesInfo.posts_per_page}`;
            if (state) queryArgs += `&category=${state}`;

            $.ajax({
                url: `${communitiesInfo.rest_url}armada-communities-block/v1/get-communities/${queryArgs}`,
                method: 'GET',
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-WP-Nonce', communitiesInfo.nonce);
                },
                success: function (response, status, xhr) {
                    const totalCount = parseInt(xhr.getResponseHeader('X-WP-Total'));
                    totalPosts = totalCount;

                    if (page === 1) $('.community-items').html('');

                    response.forEach(post => {
                        // If post.states is empty or missing, fallback to empty string
                        const statesList = (post.states && post.states.length > 0) ? post.states.join(', ') : '';
                        // Add assets display logic
                      const assetsHtml = post.assets ? `<div class="assets text-ah-midnight pt-1 w-full">${post.assets}</div>` : '';
                        const postHtml = `
                            <div class="community-item content-community w-full md:w-1/2 lg:w-1/3 md:px-5 mb-4 shape-post">
                                <div class="w-full h-full flex flex-col group relative">
                                    <div class="overflow-hidden post-image flex w-full relative z-[1] h-[15em] sm:h-[20em] md:h-[232px] 2xl:h-[257px]">                                       
                                        <a href="${post.permalink}" aria-label="${post.title}" title="${post.title}" tabindex="0" class="w-full block h-[15em] sm:h-[20em] md:h-[232px] 2xl:h-[257px]">
                                            <img src="${post.featured_image_src}" alt="${post.title}" class="w-full h-full object-cover object-center" />
                                        </a>
                                    </div>
                                    <div class="post-content bg-ah-light-blue-tint flex-grow p-[24px] md:p-[40px] flex flex-col">
                                        <div class="flex items-center justify-between gap-4">
                                            <div>
                                                <div class="eyebrow subtitle text-ah-dark-blue mb-[5px]">${statesList}</div>
                                                <h4 class="post-title text-ah-midnight group-hover:text-ah-dark-blue mb-0">
                                                    <a href="${post.permalink}" aria-label="${post.title}" title="${post.title}" tabindex="0">${post.title}</a>
                                                </h4>
                                                ${assetsHtml}
                                            </div>
                                            <a href="${post.permalink}" class="svg-link transition-colors duration-200" aria-label="${post.title}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" class="inline-block align-middle svg-arrow transition-colors duration-200">
                                                    <rect x="1" y="1" width="43" height="43" stroke="#78BDDD" stroke-width="2"/>
                                                    <path d="M24.5858 22.9999L19.2929 28.5448C19.1052 28.7425 19 29.0085 19 29.2856C19 29.5627 19.1052 29.8287 19.2929 30.0264C19.3852 30.1236 19.4952 30.2008 19.6166 30.2534C19.738 30.3061 19.8683 30.3333 20 30.3333C20.1316 30.3333 20.2619 30.3061 20.3833 30.2534C20.5047 30.2008 20.6148 30.1236 20.707 30.0264L26.7071 23.7407C26.8948 23.543 27 23.277 27 22.9999C27 22.7228 26.8948 22.4568 26.7071 22.2591L20.7073 15.9734C20.6151 15.8763 20.505 15.7991 20.3836 15.7464C20.2623 15.6937 20.1319 15.6666 20.0003 15.6666C19.8686 15.6666 19.7383 15.6937 19.6169 15.7464C19.4955 15.7991 19.3855 15.8763 19.2932 15.9734C19.1055 16.1711 19.0003 16.4371 19.0003 16.7142C19.0003 16.9913 19.1055 17.2573 19.2932 17.455L24.5858 22.9999Z" fill="#002B48"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                        $('.community-items').append(postHtml);
                    });

                    if ($('.community-items .community-item').length >= totalPosts) {
                        $('#load-more-communities').hide();
                    } else {
                        $('#load-more-communities').show();
                    }

                    if (response.length === 0 && page === 1) {
                        const noPostsHtml = '<div class="w-full text-center text-black mt-6"><p class="text-[20px] font-bold">No properties found. Please try a different state.</p></div>';
                        $('.community-items').append(noPostsHtml);
                    }
                },
            });
        }

        window.onpopstate = function (event) {
            let params = event.state || getQueryParams();
            currentPage = parseInt(params.page);
            currentState = params.category || '';
            fetchPosts(currentPage, currentState);
        };

        $('#load-more-communities').on('click', function (e) {
            e.preventDefault();
            fetchPosts(++currentPage, currentState);
        });

        $('.select-category-community .community-link').on('click', function (e) {
            e.preventDefault();
            currentState = $(this).data('category-id');
            currentPage = 1;
            fetchPosts(currentPage, currentState);
            $(".select-category-community .community-link").removeClass("active");
            $(this).addClass("active");
        });

        function loadInitialPosts() {
            let params = getQueryParams();
            currentPage = parseInt(params.page);
            currentState = params.state;
            fetchPosts(currentPage, currentState);
        }

        loadInitialPosts();
    });
})(jQuery);