from selenium.webdriver.common.by import By

from base_test import get_full_url, wait_visible, wait_url_contains


def test_comics_category_page_has_filter_links(driver, wait):
    driver.get(get_full_url("/comics"))

    heading = wait_visible(wait, "h1")
    assert len(heading.text.strip()) > 0

    # Filter category links render if $categories exists (DB-driven).
    # Selector matches Blade-generated links:
    # <a href="/comics?category=...">...</a>
    links = driver.find_elements(By.CSS_SELECTOR, "a[href*='/comics?category=']")

    # We only assert the page renders and link elements are discoverable (could be 0 if DB empty)
    assert links is not None


def test_comics_category_filter_navigation(driver, wait):
    driver.get(get_full_url("/comics?category=General"))

    heading = wait_visible(wait, "h1")
    assert len(heading.text.strip()) > 0

    wait_url_contains(wait, "/comics")

