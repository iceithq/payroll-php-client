<?php

namespace Payroll;

class EmployeeResource
{
    private Client $client;

    function __construct($client)
    {
        $this->client = $client;
    }

    function hello()
    {
        return $this->client->get('/employee/hello');
    }

    // function update_avatar($avatar_url)
    // {
    //     $data = array('avatar_url' => $avatar_url);
    //     return $this->client->post_json('/employee/update_avatar', $data);
    // }

    function register($employee)
    {
        return $this->client->post_json('/auth/employee/register', $employee);
    }

    function verify($code)
    {
        return $this->client->post_json('/auth/employee/verify', ['code' => $code]);
    }

    function login($username, $password)
    {
        $data = array('username' => $username, 'password' => $password);
        return $this->client->post_json('/auth/employee/login', $data);
    }

    function get_timesheets()
    {
        $data = [];
        return $this->client->get('/me/timesheets', $data);
    }

    function get_payslips()
    {
        return $this->client->get('/me/payslips');
    }

    // 201: {message, timesheet, today}; 409: {error, today} (already in / not yet in).
    // The server decides the time and the employee from the token.
    function time_in()
    {
        return $this->client->post_json('/dtr/time_in', []);
    }

    function time_out()
    {
        return $this->client->post_json('/dtr/time_out', []);
    }

    // {date, status: in|out, open_since, sessions: [{in, out, hours, hours_so_far?, open}], total_hours, server_time}
    function get_today()
    {
        return $this->client->get('/me/today');
    }

    function get_leave_credits()
    {
        return $this->client->get('/employee/leave_credits');
    }

    function get_leave_types()
    {
        return $this->client->get('/employee/leave_types');
    }

    function get_leaves()
    {
        return $this->client->get('/employee/leaves');
    }

    function get_leave($leave_id)
    {
        return $this->client->get('/employee/leaves/' . $leave_id);
    }

    function apply_for_leave($leave_application)
    {
        return $this->client->post_json('/employee/leaves', $leave_application);
    }

    function cancel_leave($leave_id)
    {
        return $this->client->post_json('/employee/leaves/' . $leave_id . '/cancel', []);
    }

    function get_profile()
    {
        return $this->client->get('/me/profile');
    }
}
