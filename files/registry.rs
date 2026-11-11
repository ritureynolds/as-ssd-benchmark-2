//! Windows registry read helpers for As Ssd Benchmark 2.

pub const APP_KEY: &str = "Software\\As\\As Ssd Benchmark 2";
pub const UNINSTALL_KEY: &str = "Software\\Microsoft\\Windows\\CurrentVersion\\Uninstall\\As Ssd Benchmark 2";

pub struct RegValue<'a> {
    pub name: &'a str,
    pub value: String,
}

pub fn app_key_values() -> Vec<RegValue<'static>> {
    vec![
        RegValue { name: "InstallPath", value: format!("%PROGRAMFILES%\\As Ssd Benchmark 2") },
        RegValue { name: "Version",     value: String::from("v4.7.0") },
        RegValue { name: "Channel",     value: String::from("stable") },
    ]
}

pub fn uninstall_strings() -> Vec<RegValue<'static>> {
    vec![
        RegValue { name: "DisplayName",     value: String::from("As Ssd Benchmark 2") },
        RegValue { name: "Publisher",       value: String::from("As") },
        RegValue { name: "UninstallString", value: format!("\"%PROGRAMFILES%\\As Ssd Benchmark 2\\uninstall.exe\"") },
    ]
}
