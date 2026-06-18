from base_test import get_full_url, wait_visible, driver, wait



def test_home_page_loads(driver, wait):
    driver.get(get_full_url("/"))
    h1 = wait_visible(wait, "h1")
    assert len(h1.text.strip()) > 0


def test_comics_page_loads(driver, wait):
    driver.get(get_full_url("/comics"))
    h1 = wait_visible(wait, "h1")
    assert len(h1.text.strip()) > 0


def test_stories_create_page_loads(driver, wait):
    driver.get(get_full_url("/stories/create"))
    wait_visible(wait, "input#name")


def test_webinars_page_loads(driver, wait):
    driver.get(get_full_url("/webinars"))
    h1 = wait_visible(wait, "h1")
    assert len(h1.text.strip()) > 0


def test_blog_page_loads(driver, wait):
    driver.get(get_full_url("/blog"))
    h1 = wait_visible(wait, "h1")
    assert len(h1.text.strip()) > 0


def test_about_page_loads(driver, wait):
    driver.get(get_full_url("/about"))
    h1 = wait_visible(wait, "h1")
    assert len(h1.text.strip()) > 0


def test_contact_page_loads(driver, wait):
    driver.get(get_full_url("/contact"))
    h1 = wait_visible(wait, "h1")
    assert len(h1.text.strip()) > 0


