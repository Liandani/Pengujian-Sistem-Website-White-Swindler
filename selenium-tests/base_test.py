import pytest
from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.service import Service

from webdriver_manager.chrome import ChromeDriverManager

from config import TestConfig

config = TestConfig()


def get_full_url(path: str) -> str:
    if not path.startswith("/"):
        path = "/" + path
    return config.base_url + path


@pytest.fixture(scope="function", name="driver")
def driver():
    options = Options()
    if config.headless:
        options.add_argument("--headless=new")
    options.add_argument(
        f"--window-size={config.browser_window_width},{config.browser_window_height}"
    )

    service = Service(ChromeDriverManager().install())
    drv = webdriver.Chrome(service=service, options=options)

    if config.implicit_wait_seconds:
        drv.implicitly_wait(config.implicit_wait_seconds)

    yield drv
    drv.quit()


@pytest.fixture(scope="function")
def wait(driver):
    return WebDriverWait(driver, config.explicit_wait_seconds)


def wait_visible(wait_obj, css_selector: str):
    return wait_obj.until(EC.visibility_of_element_located((By.CSS_SELECTOR, css_selector)))


def wait_url_contains(wait_obj, substring: str):
    return wait_obj.until(EC.url_contains(substring))

