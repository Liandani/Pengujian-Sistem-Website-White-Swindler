from dataclasses import dataclass


@dataclass(frozen=True)
class TestConfig:
    base_url: str = "http://127.0.0.1:8000"

    browser_window_width: int = 1280
    browser_window_height: int = 720

    headless: bool = True

    # webdriver-manager will download chromedriver automatically
    explicit_wait_seconds: int = 10
    implicit_wait_seconds: int = 0

    admin_email: str = "admin@whiteswindler.test"
    admin_password: str = "password123"

