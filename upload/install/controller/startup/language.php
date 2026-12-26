<?php
class ControllerStartupLanguage extends Controller {
	public function index() {
		// Default language code
		$code = $this->config->get('language_default');
		
		$languages = glob(DIR_LANGUAGE . '*', GLOB_ONLYDIR);
		$language_map = array();

		// [zh-tw] Normalize language codes case-insensitively and strip quality weights (;q=...)
		foreach ($languages as $language) {
			$dir = basename($language);
			$language_map[strtolower($dir)] = $dir;
		}

		if (isset($this->request->server['HTTP_ACCEPT_LANGUAGE'])) {
			$browser_languages = explode(',', $this->request->server['HTTP_ACCEPT_LANGUAGE']);

			foreach ($browser_languages as $browser_language) {
				$browser_language = strtolower(trim(explode(';', $browser_language)[0]));

				if (isset($language_map[$browser_language])) {
					$code = $language_map[$browser_language];
					break;
				}
			}
		}
		
		if (!isset($this->session->data['language']) || !is_dir(DIR_LANGUAGE . basename($this->session->data['language']))) {
			$this->session->data['language'] = $code;
		}
		
		// Language
		$language = new Language($this->session->data['language']);
		$language->load($this->session->data['language']);
		$this->registry->set('language', $language);	
	}
}
