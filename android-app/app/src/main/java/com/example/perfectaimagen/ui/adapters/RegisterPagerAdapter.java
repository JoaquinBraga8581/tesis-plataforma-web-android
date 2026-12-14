package com.example.perfectaimagen.ui.adapters;

import androidx.annotation.NonNull;
import androidx.fragment.app.Fragment;
import androidx.fragment.app.FragmentActivity;
import androidx.viewpager2.adapter.FragmentStateAdapter;

import com.example.perfectaimagen.ui.fragments.RegisterStep1Fragment;
import com.example.perfectaimagen.ui.fragments.RegisterStep2Fragment;

public class RegisterPagerAdapter extends FragmentStateAdapter {

    public RegisterPagerAdapter(@NonNull FragmentActivity fragmentActivity) {
        super(fragmentActivity);
    }

    @NonNull
    @Override
    public Fragment createFragment(int position) {
        switch (position) {
            case 0:
                return new RegisterStep1Fragment();
            case 1:
                return new RegisterStep2Fragment();
            default:
                return new RegisterStep1Fragment();
        }
    }

    @Override
    public int getItemCount() {
        return 2;
    }
} 