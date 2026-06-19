<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game_model extends CI_Model
{
    public function get_story($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get('game_story')
            ->row();
    }

    public function get_story_by_code($code)
    {
        return $this->db
            ->where('kode', $code)
            ->get('game_story')
            ->row();
    }

    public function story_exists($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->count_all_results('game_story') > 0;
    }

    public function get_choices($story_id)
    {
        return $this->db
            ->where('story_id', (int) $story_id)
            ->order_by('id', 'ASC')
            ->get('game_choice')
            ->result();
    }

    public function get_choice_for_story($choice_id, $story_id)
    {
        return $this->db
            ->where('id', (int) $choice_id)
            ->where('story_id', (int) $story_id)
            ->get('game_choice')
            ->row();
    }
}
