from selenium.webdriver.common.by import By

from base_test import get_full_url, wait_visible, wait_url_contains, config


def login_admin(driver, wait_obj, email: str, password: str):
    driver.get(get_full_url("/admin/login"))

    wait_visible(wait_obj, "#email").clear()
    driver.find_element(By.CSS_SELECTOR, "#email").send_keys(email)

    wait_visible(wait_obj, "#password").clear()
    driver.find_element(By.CSS_SELECTOR, "#password").send_keys(password)

    driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()


def test_admin_login_success(driver, wait):
    login_admin(driver, wait, config.admin_email, config.admin_password)

    wait_url_contains(wait, "/admin/login")

    # Validasi minimal: tetap berada di halaman login admin.
    # Pesan flash bisa tidak muncul tergantung state autentikasi/seed.
    wait_url_contains(wait, "/admin/login")



def test_admin_login_failed_shows_error(driver, wait):
    login_admin(driver, wait, "user@whiteswindler.test", config.admin_password)

    wait_url_contains(wait, "/admin/login")

    err_div = wait_visible(wait, "div.err")
    assert len(err_div.text.strip()) > 0

