<?php
class ModelLocalisationZone extends Model {
	public function getZone($zone_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "zone WHERE zone_id = '" . (int)$zone_id . "' AND status = '1'");

		return $query->row;
	}

	public function getZonesByCountryId($country_id) {
		$zone_data = $this->cache->get('zone.' . (int)$country_id);

		if (!$zone_data) {
			// [zh-tw] Sort Taiwan (country_id = 206) counties/cities geographically from north to south
			if ((int)$country_id === 206) {
				$tw_order = "'KL','TP','NTP','TY','HC','HCC','MLC','TC','JHC','NTC','ULC','JY','JYC','TN','KH','PTC','YLC','HLC','TTC','PHC','KMC','LCHC'";
				$order_by = "FIELD(code, {$tw_order}) = 0, FIELD(code, {$tw_order}), zone_id";
			} else {
				$order_by = 'name';
			}

			$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "zone WHERE country_id = '" . (int)$country_id . "' AND status = '1' ORDER BY " . $order_by);

			$zone_data = $query->rows;

			$this->cache->set('zone.' . (int)$country_id, $zone_data);
		}

		return $zone_data;
	}
}