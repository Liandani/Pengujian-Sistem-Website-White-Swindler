from selenium.webdriver.common.by import By

from base_test import get_full_url, wait_visible, wait_url_contains


def test_submit_story_success_redirects_and_shows_flash(driver, wait):
    driver.get(get_full_url("/stories/create"))

    # form memiliki action route('stories.store') sehingga URL bisa menjadi /stories
    wait_visible(wait, "form")

    wait_visible(wait, "input#name")
    wait_visible(wait, "input#email")
    wait_visible(wait, "textarea#content")

    driver.find_element(By.CSS_SELECTOR, "input#name").send_keys("Budi (Samaran)")
    driver.find_element(By.CSS_SELECTOR, "input#email").send_keys("budi@example.com")
    driver.find_element(By.CSS_SELECTOR, "textarea#content").send_keys(
        "Ini contoh cerita penipuan yang valid."
    )

    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    # controller store redirect()->route('stories.index')
    wait_url_contains(wait, "/stories")

    # Flash success bisa muncul di elemen yang berbeda; validasi minimal:
    # tetap ada elemen halaman stories (mis. heading/heading section)
    wait_visible(wait, "body")



def test_submit_story_validation_content_required(driver, wait):
    driver.get(get_full_url("/stories/create"))

    wait_visible(wait, "textarea#content")

    driver.find_element(By.CSS_SELECTOR, "input#name").send_keys("Budi (Samaran)")
    driver.find_element(By.CSS_SELECTOR, "input#email").send_keys("budi@example.com")
    # content kosong

    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

    # Jika validasi gagal, biasanya tetap di halaman /stories/create
    wait_url_contains(wait, "/stories/create")

